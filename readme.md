# Procure

Procure.ke

## Deployment

To deploy this project run

```bash
git clone https://f_mwaniki@bitbucket.org/tierdata/procure_.git procure
cd procure
composer install
npm install
npm run dev
cp .env.example .env
php artisan key:generate
Create db and enter database name, user, and password in .env
php artisan migrate
php artisan storage:link
Add your app url to .env APP_URL (e.g. http://procure:8080) 
```

## Services

This project uses the emailservice.service on 67.207.73.89:8082 to send emails. Restart it if emails don't send
