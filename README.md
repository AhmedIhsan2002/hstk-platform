# منصة حصتك التعليمية

منصة متكاملة للدروس الخصوصية عن بعد، تتيح للطلاب والمعلمين والمسوقين التسجيل والتفاعل.

## 🚀 المميزات

- نظام تسجيل متكامل (طلاب، معلمين، مسوقين، أدمن)
- باقات تعليمية ديناميكية مع أسعار ومميزات
- فيديوهات تعليمية مع شريط بحث
- نظام هدايا (إهداء باقات للآخرين)
- سلة مشتريات متكاملة
- نظام طلبات مع دفع عبر فودافون كاش
- لوحة تحكم احترافية (Filament)
- رسوم بيانية وإحصائيات
- ربط واتساب

## 🛠️ التقنيات المستخدمة

- Laravel 11
- Filament 3.2
- MySQL
- TailwindCSS
- Bootstrap

## 📦 متطلبات التشغيل

- PHP >= 8.2
- Composer
- MySQL
- Node.js & NPM

## 🔧 خطوات التثبيت

```bash
git clone https://github.com/AhmedIhsan2002/hstk-platform.git
cd hstk-platform
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
php artisan serve
