# Flash Contacts - CodeIgniter 4 Application

## Project Overview

Flash Contacts is a modern, responsive contact management system built with CodeIgniter 4, HTMX, and Bootstrap 5. This application demonstrates a "flash" approach to web development with real-time interactions, seamless CRUD operations, and a polished user interface without traditional page reloads.

### Key Technologies
- **Backend**: CodeIgniter 4 (PHP 8.1+)
- **Frontend**: Bootstrap 5 + HTMX 2.0
- **Database**: MySQL/MariaDB
- **Testing**: PHPUnit 10.5
- **Build Tool**: Composer

### Architecture
- **MVC Pattern**: Controllers handle business logic, Models manage data, Views render UI
- **HTMX Integration**: Enables dynamic updates without full page refreshes
- **Component-based Views**: Modular view structure with partials for reusable components
- **RESTful API-like Endpoints**: Controllers return HTML fragments for HTMX requests

## Development Setup

### Prerequisites
- PHP 8.1 or higher
- Composer
- MySQL/MariaDB
- Web server (Apache/Nginx) or PHP built-in server

### Installation Steps

1. **Clone and Install Dependencies**
   ```bash
   composer install
   ```

2. **Environment Configuration**
   ```bash
   cp env .env
   # Edit .env file:
   CI_ENVIRONMENT = development
   app.baseURL = 'http://localhost:8080/'
   # Configure database settings
   ```

3. **Database Setup**
   ```bash
   # Create database and run migrations
   php spark migrate
   ```

4. **Set Permissions**
   ```bash
   chmod -R 777 writable/
   ```

### Running the Application

**Development Server:**
```bash
php spark serve
```

**Alternative (using built-in PHP server):**
```bash
php -S localhost:8080 -t public
```

The application will be available at `http://localhost:8080`

## Key Commands

### CodeIgniter CLI (Spark)
```bash
# Start development server
php spark serve

# Database migrations
php spark migrate
php spark migrate:rollback

# Create new components
php spark make:controller ControllerName
php spark make:model ModelName
php spark make:migration MigrationName

# Clear cache
php spark cache:clear
```

### Testing
```bash
# Run all tests
composer test
# or
phpunit

# Run specific test
phpunit tests/feature/ContactsTest.php
```

### Development Tools
```bash
# Update dependencies
composer update

# Install new package
composer require package-name

# Generate autoloader
composer dump-autoload
```

## Project Structure

```
/app/
├── Config/          # Configuration files
├── Controllers/     # Application controllers
│   └── Contacts.php # Main contact management controller
├── Database/        # Database migrations and seeds
├── Models/          # Data models
├── Views/           # View templates
│   ├── layout.php   # Main layout template
│   └── contacts/    # Contact-related views
│       ├── index.php      # Main contacts page
│       ├── _rows.php      # Table rows partial
│       └── _edit_form.php # Edit form modal
├── Helpers/         # Custom helper functions
└── Filters/         # Request filters

/public/             # Web root directory
/writable/           # Writable directory for logs, cache, uploads
/tests/              # Test files
/vendor/             # Composer dependencies
```

## Features Implemented

### Core Functionality
- ✅ **Contact CRUD Operations**: Create, Read, Update, Delete contacts
- ✅ **Real-time Search**: Live search with debouncing (500ms delay)
- ✅ **CSV Import/Export**: Bulk data management with large file support
- ✅ **Flash Messages**: Success/error notifications with auto-dismiss
- ✅ **Responsive Design**: Mobile-first Bootstrap 5 interface

### Advanced Features
- ✅ **HTMX Integration**: Dynamic updates without page reloads
- ✅ **Modal Forms**: Bootstrap modals for add/edit operations
- ✅ **Validation**: Client and server-side validation with duplicate detection
- ✅ **Batch Processing**: Efficient bulk imports with progress tracking
- ✅ **File Upload Handling**: Secure CSV file processing with size limits

### UI/UX Features
- ✅ **Gradient Backgrounds**: Modern visual design
- ✅ **Hover Effects**: Interactive table rows and buttons
- ✅ **Loading States**: Visual feedback during operations
- ✅ **Confirmation Dialogs**: Delete confirmations with HTMX
- ✅ **Navigation**: Responsive navbar with mobile support

## Development Conventions

### Code Style
- Follow PSR-12 coding standards
- Use meaningful variable and method names
- Keep controllers thin, models focused on data logic
- Use dependency injection where appropriate

### File Organization
- Controllers in `app/Controllers/`
- Models in `app/Models/`
- Views organized by feature in `app/Views/`
- Database migrations in `app/Database/Migrations/`

### HTMX Patterns
- Use `hx-target` to specify update targets
- Use `hx-swap-oob="true"` for flash messages
- Implement proper loading states and error handling
- Return HTML fragments for AJAX requests

### Database Conventions
- Use CodeIgniter migrations for schema changes
- Follow naming conventions: snake_case for columns, PascalCase for models
- Implement proper foreign key relationships
- Use timestamps for audit trails

## Testing Strategy

### Test Structure
- Unit tests for models and business logic
- Feature tests for controller endpoints
- Integration tests for HTMX interactions
- Database tests with fixtures

### Running Tests
```bash
# All tests
phpunit

# With coverage
phpunit --coverage-html build/coverage

# Specific test file
phpunit tests/Unit/ContactModelTest.php
```

## Configuration

### Environment Variables
Key `.env` settings:
- `CI_ENVIRONMENT`: development/production
- `app.baseURL`: Application base URL
- `database.default.*`: Database connection settings
- `app.sessionDriver`: Session storage method

### Database Configuration
Default database settings in `.env`:
```ini
database.default.hostname = localhost
database.default.database = flash_contacts
database.default.username = root
database.default.password = 
database.default.DBDriver = MySQLi
```

## Security Considerations

- Input validation and sanitization
- CSRF protection enabled
- SQL injection prevention via Query Builder
- File upload restrictions (CSV only, size limits)
- XSS protection with output escaping
- Secure session management

## Performance Optimization

- Database query optimization with proper indexing
- Efficient bulk operations using `insertBatch()`
- HTMX reduces server load by avoiding full page reloads
- CSS/JS loaded from CDN for better caching
- Minimal server-side rendering for HTMX requests

## Future Enhancements

Based on TODO.md, planned features include:
- Contact categories and groups
- Advanced search and filtering
- Contact details view with additional fields
- Profile picture uploads
- Export to multiple formats (PDF, Excel)
- API endpoints for mobile app integration
- User authentication and multi-user support

## Troubleshooting

### Common Issues
1. **Permission Errors**: Ensure `writable/` directory is writable (755 or 777)
2. **Database Connection**: Check `.env` database settings
3. **HTMX Not Working**: Verify CDN links and JavaScript console
4. **CSV Import Fails**: Check file format and size limits

### Debug Mode
Enable debug mode in `.env`:
```ini
CI_ENVIRONMENT = development
```

### Logging
Check logs in `writable/logs/log-*.php` for detailed error information.

## Contributing

1. Follow existing code conventions
2. Write tests for new features
3. Update documentation
4. Use meaningful commit messages
5. Test thoroughly before submitting changes

## License

MIT License - see LICENSE file for details.