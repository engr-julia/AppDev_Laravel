<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

# Laravel Activity 6: The Nexus
**Student:** Rodrigo, Julia T. (3BSCS-1)

This documentation covers the development of a custom task management dashboard built within a Laravel project.

---

## 1. Project Initialization
The project is running on **Laravel 13**. The default welcome page confirms that the local development environment is set up correctly.

![Laravel 13 Welcome Page](images/1.jpg)

*The default Laravel 13 welcome screen confirming successful installation.*

## 2. Authentication System
A standard Login screen has been implemented using a Laravel starter kit.

![Laravel Authentication](images/2.jpg)

*Secure login interface with email, password, and "Remember me" functionality.*

## 3. "The Nexus" Dashboard
This custom-built task management tool, titled **"The Nexus: My External Brain,"** serves as the primary application interface.

![The Nexus Dashboard](images/3.jpg)

*The main Nexus dashboard showing the task creation form and the active project list.*

### Core Functionalities
The application demonstrates full CRUD capabilities:
* **Create/Update**: Users can add or modify task names, priorities, and deadlines.
* **Read**: Tasks are organized in a clear, tabular format.
* **Feedback**: Visual success alerts confirm actions.

![Updating Task](images/4.jpg)

*The edit interface allowing users to modify existing task details.*

![Update Confirmation](images/5.jpg)

*Flash message confirming that a task has been updated successfully.*

### Navigation and Organization
The sidebar allows for quick navigation between different task statuses.

![Filtering Tasks](images/6.jpg)

*Navigation menu used to filter tasks by status (To Do, In Progress, Completed).*

## 4. The Vault (Archiving System)
A specialized section for managing deleted or completed tasks with a restoration option.

![Moving to Vault Confirmation](images/7.jpg)

*System prompt asking for user confirmation before moving a task to the Vault.*

![Move Success Feedback](images/8.jpg)

*Visual confirmation indicating a task has been successfully moved to the Vault.*

![Vault Interface](images/9.jpg)

*The Vault view, listing archived "Deleted Memories" with their original timestamps.*

![Reviving Task](images/10.jpg)

*The restoration process used to revive an archived task back to the active list.*

## 5. System Management & Cleanup
Additional views focusing on bulk management and system state.

![Task Selection](images/11.jpg)

*Checkbox selection system for managing multiple tasks simultaneously.*

![Action Confirmation](images/12.jpg)

*Final confirmation dialog for permanent deletions or bulk status updates.*

![Empty State View](images/13.jpg)

*Dashboard view showing the "Empty State" when no tasks are currently pending.*

---

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
