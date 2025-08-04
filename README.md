##Clone the repositories:
Frontend mylibrary
Backend: my_project (Laravel API)

##Set up the Laravel Backend:

Navigate to the my_project directory.
Run composer install to install PHP dependencies.
Configure .env and set up database credentials.
Run php artisan migrate and php artisan serve.

##Set up the React Frontend (this project):

Run npm install to install dependencies.
Create a .env file and add your backend API base URL:

REACT_APP_API_BASE_URL=http://127.0.0.1:8000/api

##Start the app with npm start.

#Important
Make sure the backend Laravel server is running before starting the frontend.

Cross-Origin Resource Sharing (CORS) should be properly configured in Laravel to allow API requests from the frontend.

