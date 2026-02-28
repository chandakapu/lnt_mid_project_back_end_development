# Londo Bell Employee Management System

A comprehensive employee management system built with Laravel 12 for managing employee records and departments.

## Features

### Employee Management
- **CRUD Operations** - Create, read, update, and delete employees
- **Advanced Search & Filtering** - Search by name, email, employee ID, or position
- **Department Assignment** - Assign employees to departments
- **Manager Hierarchy** - Track reporting relationships and subordinates
- **Soft Deletes** - Recover deleted employees (with restore functionality)
- **Export to CSV** - Download employee data as CSV files
- **Status Tracking** - Track employee status (active, inactive, terminated, on leave)

### Department Management
- **Department CRUD** - Create and manage departments
- **Employee Count** - Track number of employees per department
- **Location Tracking** - Record department locations
- **Soft Deletes** - Recover deleted departments

### Validation Rules
- Employee name: 5-20 characters
- Age: Must be greater than 20 years
- Address: 10-100 characters
- Phone: 9-12 characters, must start with 08
- Email: Valid and unique
- Circular reference prevention for manager assignments

### Security & Authorization
- **Policy-based Authorization** - Granular access control
- **XSS Protection** - Input sanitization on all forms
- **CSRF Protection** - Built-in Laravel CSRF protection
- **SQL Injection Prevention** - Using Eloquent ORM

### UI/UX Improvements
- **Dark Mode Support** - Full dark mode theme
- **Responsive Design** - Mobile-friendly interface
- **Toast Notifications** - Modern, dismissible notifications
- **Confirmation Modals** - Styled confirmation dialogs
- **Loading States** - Prevent double submissions with loading indicators
- **Character Counters** - Real-time character count for text inputs
- **Phone Formatting** - Auto-format phone numbers
- **Unsaved Changes Warning** - Alert when leaving with unsaved changes

### Performance Optimizations
- **Database Indexing** - Optimized queries on frequently accessed columns
- **Query Caching** - Dashboard stats cached for 5 minutes
- **Eager Loading** - Prevent N+1 queries
- **Model Scopes** - Reusable query scopes for cleaner code

### Developer Experience
- **Form Request Classes** - Centralized validation logic
- **API Resources** - Consistent data transformation
- **Event System** - Employee activity logging via events
- **Model Scopes** - Reusable query methods
- **Composer Scripts** - Convenient development commands

## Tech Stack

- **Backend:** Laravel 12.x, PHP 8.2+
- **Frontend:** Blade Templates, TailwindCSS 4, Vite 7
- **Database:** SQLite (default) / MySQL / PostgreSQL
- **Development Tools:** Laravel Sail (Docker), PHPUnit, Vite

## Installation

### Prerequisites

- PHP 8.2 or higher
- Composer
- Node.js & npm
- Git

### Quick Setup

1. **Clone the repository**
   ```bash
   git clone https://github.com/chandakapu/londo-bell-employee.git
   cd londo-bell-employee
   ```

2. **Install dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Configure environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Set up database**
   ```bash
   # For SQLite (default)
   touch database/database.sqlite

   # Run migrations
   php artisan migrate
   ```

5. **Build assets**
   ```bash
   npm run build
   ```

6. **Seed the database (optional)**
   ```bash
   php artisan db:seed
   ```

7. **Start development server**
   ```bash
   php artisan serve
   ```

8. **Access the application**
   ```
   http://localhost:8000
   ```

### Using Composer Scripts

This project includes helpful composer scripts:

- **Full setup:** `composer setup`
- **Development mode:** `composer dev` (runs server, queue, logs, and Vite)
- **Run tests:** `composer test`

## Project Structure

```
londo-bell-employee/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── EmployeeController.php
│   │   │   ├── DepartmentController.php
│   │   │   └── DashboardController.php
│   │   └── Requests/
│   │       ├── StoreEmployeeRequest.php
│   │       ├── UpdateEmployeeRequest.php
│   │       ├── StoreDepartmentRequest.php
│   │       └── UpdateDepartmentRequest.php
│   ├── Models/
│   │   ├── Employee.php
│   │   ├── Department.php
│   │   └── User.php
│   ├── Policies/
│   │   ├── EmployeePolicy.php
│   │   └── DepartmentPolicy.php
│   ├── Events/
│   │   ├── EmployeeCreated.php
│   │   ├── EmployeeUpdated.php
│   │   └── EmployeeDeleted.php
│   └── Listeners/
│       └── LogEmployeeActivity.php
├── resources/
│   ├── views/
│   │   ├── employees/
│   │   ├── departments/
│   │   ├── components/
│   │   └── layouts/
│   ├── css/
│   └── js/
├── database/
│   ├── migrations/
│   ├── factories/
│   └── seeders/
└── routes/
    └── web.php
```

## API Endpoints

| Method | Route | Description |
|--------|-------|-------------|
| GET | `/employees` | List all employees |
| GET | `/employees/create` | Show create form |
| POST | `/employees` | Store new employee |
| GET | `/employees/{id}` | View employee details |
| GET | `/employees/{id}/edit` | Show edit form |
| PUT/PATCH | `/employees/{id}` | Update employee |
| DELETE | `/employees/{id}` | Soft delete employee |
| GET | `/employees-export` | Export employees to CSV |
| GET | `/departments` | List all departments |

## Testing

Run the test suite:

```bash
composer test
```

## Features in Detail

### Soft Deletes
Both Employee and Department models support soft deletes. Deleted records can be:
- Viewed in the admin panel (with trashed)
- Restored using the restore functionality
- Permanently deleted using force delete

### Model Scopes
Useful query scopes available on Employee model:
- `active()` - Get only active employees
- `inactive()` - Get only inactive employees
- `activeRecord()` - Get records marked as active
- `byDepartment($id)` - Filter by department
- `byStatus($status)` - Filter by status
- `search($query)` - Search by name, email, or position
- `recentlyHired($days)` - Get recently hired employees

### Events & Listeners
The system logs employee activities:
- `EmployeeCreated` - Logged when new employee is created
- `EmployeeUpdated` - Logged with changes when employee is updated
- `EmployeeDeleted` - Logged when employee is soft deleted

### Caching
Dashboard statistics are cached for 5 minutes to improve performance. Cache is automatically invalidated on data changes.

## Security Notes

- Never commit `.env` file to version control
- Keep `APP_KEY` secure in production
- Use HTTPS in production environments
- Input sanitization is applied to all user inputs
- Policy-based authorization controls access

## Accessibility

- ARIA labels on interactive elements
- Keyboard navigation support
- Screen reader friendly
- Focus management in modals
- High contrast mode support (via dark mode)

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)

## Contributing

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## Changelog

### Version 1.1.0 (Current)
- ✅ Added soft deletes for Employee and Department models
- ✅ Implemented Form Request classes for validation
- ✅ Added database indexes for performance
- ✅ Created Policy-based authorization
- ✅ Added API Resources for data transformation
- ✅ Implemented Model Scopes for cleaner queries
- ✅ Created Event system for activity logging
- ✅ Added confirmation modals for delete actions
- ✅ Implemented toast notification system
- ✅ Added loading states for form submissions
- ✅ Added character counters for text inputs
- ✅ Added phone number formatting
- ✅ Implemented unsaved changes warning
- ✅ Added CSV export functionality
- ✅ Implemented dashboard caching
- ✅ Added comprehensive test coverage

### Version 1.0.0 (Initial Release)
- Basic CRUD operations for employees and departments
- Search and filter functionality
- Department assignment
- Basic validation

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Support

For issues and feature requests, please create an issue in the repository.

---

**Built with ❤️ using Laravel 12**
