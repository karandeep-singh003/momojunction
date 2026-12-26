# Momos Junction: naya design

## Chalana

1. `Start-Website.bat` par double-click kar. Browser mein http://127.0.0.1:8000 khulega.
2. Pehli baar yeh `.env` file khud bana dega. Usme `DB_PASSWORD=` ke aage XAMPP wali `.env` ka password daal.
3. XAMPP mein MySQL chalu kar, phir is folder ke terminal mein ek baar chala:
   `D:\XAMPP\php\php.exe artisan migrate`
   Yeh `enquiries` table mein `topic` column jodta hai. Purana data safe rehta hai.

## Kya kahan badlega

| Kya | Kahan |
|---|---|
| Bade headlines, menu, prices, timing, phone, map, hero ki plates | `config/restaurant.php` |
| Reviews | `config/reviews.php` |
| Colours aur spacing (`--gap`) | `public/css/site.css`, upar `:root` mein |
| Page ka order | `resources/views/home.blade.php` |
| Har section ka HTML | `resources/views/sections/` |
| Owner aur franchise form ka page | `resources/views/pages/contact.blade.php` |

## Dish ki photo jodna

Photo ko `public/images/menu/` mein dish ke naam se daal, jaise `Masala paneer tikka` ke liye `masala-paneer-tikka.png`.
Code nahi badalna. `.webp`, `.png` aur `.jpg` teeno chalte hain.

Founder ki photo: `public/images/founder.jpg` (4:5).

## Contact form ka email chalu karna

1. Gmail account mein 2-Step Verification on kar.
2. Google Account mein "App passwords" se naya password bana.
3. `.env` mein yeh bhar:

```
OWNER_EMAIL=owner ka email
MAIL_MAILER=smtp
MAIL_USERNAME=bhejne wala gmail
MAIL_PASSWORD=app password, bina space ke
```

`.env` kisi ko mat bhejna aur GitHub par mat daalna.
Saare messages terminal mein dekhne ke liye: `D:\XAMPP\php\php.exe artisan enquiries:list`

## Live karne se pehle

- Domain ka document root `public` folder par set kar.
- `.env`: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://tera-domain`, `SESSION_SECURE_COOKIE=true`.
- `public/robots.txt` mein sitemap ka domain check kar.
- Prices, photos, reviews, phone numbers aur WhatsApp owner se confirm kar.
- Live site par form bhar ke dekh ki email aaya ya nahi.
