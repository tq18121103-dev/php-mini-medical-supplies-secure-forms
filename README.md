# Lab04 - PHP Secure Forms & Sessions

PHP Medical Supplies Management Application demonstrating:

- Server-side Validation
- Flash Messages
- PRG Pattern (Post Redirect Get)
- Honeypot Anti-Spam
- Rate Limiting
- Session Authentication
- Session Regeneration
- Session Timeout
- Secure Cookie Configuration
- Authorization Guard

## Demo Account

Email:
student@example.com

Password:
123456

## Features

### Medical Supply Form

- Required field validation
- Email validation
- Phone pattern validation
- Allowed group validation
- Old input persistence
- Error messages per field
- Honeypot anti-spam protection
- Rate limit protection
- PRG pattern

### Authentication

- Login form
- Password hashing
- Password verification
- Session regeneration after login
- Dashboard authorization guard
- Secure logout

### Session Security

- Session timeout
- HttpOnly cookies
- SameSite=Lax cookies
- User-Agent validation

## Tested Scenarios

- Empty form validation
- Invalid email format
- Invalid phone format
- Invalid group value
- Honeypot spam detection
- Rate limit protection
- PRG refresh protection
- Invalid login
- Valid login
- Dashboard guard
- Logout
- Session timeout
- Cookie security flags

public/
src/
 ├── Controllers/
 ├── Core/
 ├── Support/
 └── Data/

storage/
views/
vendor/

## Author

Ngo Thuy Quynh