## Project Description

This project uses **Laravel 12**. It may look simple but I tried to keep the UI a little fancy.  
I could have used Datatables but chose not to, because I wanted to style things myself.

When the page first loads you will see a **project dropdown**, and buttons for **Add Project** and **Add Task**.  
You can add projects first, then add tasks and assign the tasks to those projects.

Once you select a project from the dropdown, only the tasks belonging to that project are shown.

Each task has **Edit** and **Delete** buttons. I used **SweetAlert2** for alerts and **Bootstrap Modals** for the pop-up form layouts.

The main feature is **Drag and Drop reordering of tasks**, I used **jQuery UI Sortable** for that. When you drag a task and drop it into a different position, its priority automatically updates.



## How To Setup & Deploy

1. Clone the repository

2. Run:
   composer install

3. Copy .env.example to .env  
   and update your database credentials

4. Run:
   php artisan key:generate

5. Run database migrations:
   php artisan migrate

6. Install frontend dependencies:
   npm install

7. Compile assets:
   npm run dev    
   npm run build   

8. To Run Local Server:
   php artisan serve


## Deployment Instructions (AWS)
1. Launch Ubuntu server in AWS portal Using EC2
2. Install PHP, Composer, Nginx in the server
3. Upload project to /var/www
4. Configure Nginx virtualhost
5. Set .env, permissions, run migrations, npm run build
6. After all the above steps try your configured domain in the browser. 