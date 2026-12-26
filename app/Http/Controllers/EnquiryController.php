<?php

namespace App\Http\Controllers;

use App\Mail\EnquiryReceived;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Throwable;

class EnquiryController extends Controller
{
    // The choices shown on the form. Change the wording here only.
    public const TOPICS = ['Franchise', 'Feedback', 'Something else'];
    public const SPACES = ['Yes', 'I’m looking for one', 'Not yet'];
    public const TIMELINES = ['Within 3 months', '3 to 6 months', 'Later', 'Just exploring'];

    // Save the message in MySQL and email it to the owner.
    public function store(Request $request): RedirectResponse
    {
        $returnUrl = route('contact').'#form';

        // The website field is hidden from people. Reject automated submissions that fill it.
        $validator = Validator::make($request->all(), [
            'topic' => ['required', Rule::in(self::TOPICS)],
            'name' => 'required|string|max:100',
            'phone' => ['required', 'string', 'regex:/^[6-9][0-9]{9}$/'],
            'email' => 'nullable|email|max:150',
            'city' => 'nullable|required_if:topic,Franchise|string|max:100',
            'space' => ['nullable', 'required_if:topic,Franchise', Rule::in(self::SPACES)],
            'timeline' => ['nullable', 'required_if:topic,Franchise', Rule::in(self::TIMELINES)],
            'message' => 'nullable|required_unless:topic,Franchise|string|max:1000',
            'consent' => 'accepted',
            'website' => 'prohibited',
        ], [
            'topic.*' => 'Choose what your message is about.',
            'name.required' => 'Enter your name.',
            'phone.*' => 'Enter a 10-digit Indian mobile number.',
            'email.*' => 'Enter a full email address, like name@example.com.',
            'city.required_if' => 'Enter the city or area.',
            'space.*' => 'Choose one.',
            'timeline.*' => 'Choose one.',
            'message.required_unless' => 'Write a message.',
            'consent.accepted' => 'Tick the box so we can contact you.',
        ]);

        // Return to the form with the visitor's entries so they can fix errors.
        if ($validator->fails()) {
            return redirect($returnUrl)->withErrors($validator)->withInput();
        }

        $data = $validator->validated();
        $franchise = $data['topic'] === 'Franchise';
        $enquiry = [
            'topic' => $data['topic'],
            'name' => $data['name'],
            'phone' => $data['phone'],
            'email' => $data['email'] ?? null,
            // Ignore franchise answers left over from switching topics.
            'city' => $franchise ? $data['city'] : null,
            'space' => $franchise ? $data['space'] : null,
            'timeline' => $franchise ? $data['timeline'] : null,
            'message' => $data['message'] ?? null,
        ];

        // Do both jobs separately. The message is safe if either one works.
        $saved = $this->save($enquiry);
        $emailed = $this->email($enquiry);

        if (! $saved && ! $emailed) {
            return redirect($returnUrl)->withInput()->withErrors([
                'storage' => 'Your message was not sent. Try again, or call the shop.',
            ]);
        }

        // Redirect after success so a refresh cannot send the form again.
        return redirect($returnUrl)->with('received', true);
    }

    private function save(array $enquiry): bool
    {
        try {
            return DB::table('enquiries')->insert($enquiry + ['consented_at' => now()]);
        } catch (Throwable $error) {
            // Log the type only. Never log the visitor's details or database credentials.
            logger()->error('Enquiry was not saved.', ['error' => $error::class, 'code' => $error->getCode()]);

            return false;
        }
    }

    private function email(array $enquiry): bool
    {
        $owner = config('restaurant.owner_email');
        // The log mailer only writes to a file, so it does not count as delivered.
        if (! $owner || config('mail.default') === 'log') {
            logger()->warning('Enquiry email skipped. Set OWNER_EMAIL and MAIL_* in .env.');

            return false;
        }

        try {
            Mail::to($owner)->send(new EnquiryReceived($enquiry));

            return true;
        } catch (Throwable $error) {
            logger()->error('Enquiry email was not sent.', ['error' => $error::class, 'code' => $error->getCode()]);

            return false;
        }
    }
}
