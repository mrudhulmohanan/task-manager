
# Internal Task Manager

A task management application built using Laravel, PHP, MySQL, Blade and Bootstrap.

## Requirements

- PHP 8.2+
- Composer
- MySQL
- Node.js (if frontend assets are required)

## Installation

1. Clone the repository:

   git clone https://github.com/mrudhulmohanan/task-manager.git

2. Enter the project folder:

   cd task-manager

3. Install PHP dependencies:

   composer install

4. Create the environment file:

   copy .env.example .env

5. Generate the application key:

   php artisan key:generate

6. Create a MySQL database named:

   task_manager

7. Update the database configuration in `.env`:

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=task_manager
   DB_USERNAME=root
   DB_PASSWORD=

8. Run migrations and seed sample data:

   php artisan migrate:fresh --seed

9. Start the application:

   php artisan serve

10. Open:

    http://127.0.0.1:8000

## Test Login

Email: test@example.com

Password: Test@1234

Other seeded users have the password `password`.

## Features

### Authentication
- User registration and login
- Password hashing
- Optional UAE mobile number validation
- Authentication middleware
- Logout

### Projects
- Create, view, update and delete projects
- Project owner authorization
- Project task counts
- Task filtering by status
- Pagination

### Tasks
- Create, view, update and delete tasks
- Assign tasks to registered users
- Set task status and priority
- Add multiple tags
- Filter and search assigned tasks
- Soft deletion
- Pagination

### Task Permissions
- Project owners can manage their projects and tasks.
- Assigned users can view their assigned tasks and change only their status.
- Other users cannot access tasks they are not authorized to view.

### Tags
- Create, update and delete tags
- Tags can be shared across tasks.
- Deleting a tag removes its pivot-table associations but does not delete tasks.

### Dashboard
- Total projects owned by the logged-in user
- Total tasks assigned to the logged-in user
- Open tasks assigned to the logged-in user

## Database Relationships

- User has many Projects.
- Project belongs to a User.
- Project has many Tasks.
- Task belongs to a Project.
- Task belongs to an assigned User.
- User has many assigned Tasks.
- Task belongs to many Tags.
- Tag belongs to many Tasks.


### Tag Deletion Behaviour

Tags can be managed by any authenticated user.

When a tag is deleted, all associations between that tag and tasks are automatically removed from the `tag_task` pivot table through the database's cascading foreign key constraint.

The tasks themselves are not deleted or modified. Any other tags associated with those tasks remain intact.

For example, if a task has the tags `Bug`, `Urgent`, and `Backend`, deleting the `Urgent` tag removes only that association. The task and its remaining tags are preserved.

This approach prevents accidental task deletion and keeps task records independent of tag management.


## Technologies

- Laravel 12
- PHP 8.2+
- MySQL
- Blade
- Bootstrap 5
