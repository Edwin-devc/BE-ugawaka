# Service Booking Backend Implementation

## Overview

This is a comprehensive backend management system for a home service provider application. The system connects service providers (plumbers, electricians, mechanics) with customers who need in-home services.

## System Architecture

### Key Entities

#### 1. **Users**
- Base authentication entity for all types (Admin, Provider, Customer)
- Fields: `name`, `email`, `password`, `user_type`, `email_verified_at`
- User types: `admin`, `provider`, `customer`

#### 2. **Services**
- Service categories/types (e.g., Plumbing, Electrical, Mechanics)
- Fields: `name`, `description`, `icon`
- One service can have multiple providers

#### 3. **Providers**
- Users offering services
- One-to-one relationship with User (through user_type)
- Can only provide ONE service type
- Fields:
  - `user_id`: Link to User
  - `service_id`: The service they provide
  - `phone`: Contact number
  - `hourly_rate`: Service rate
  - `rating`: Average rating (1-5)
  - `status`: `active`, `inactive`, or `suspended`
  - `bio`: Professional bio
  - `total_bookings`: Count of completed bookings

#### 4. **Provider Locations**
- Locations where a provider offers services
- Fields:
  - `provider_id`: Link to Provider
  - `city`: Service city
  - `postal_code`: Service postal code
  - `latitude`, `longitude`: Coordinates
  - `service_radius_km`: Service area radius

#### 5. **Customers**
- Users requesting services
- One-to-one relationship with User
- Fields:
  - `user_id`: Link to User
  - `phone`: Contact number
  - `address`: Home address
  - `city`: City
  - `postal_code`: Postal code

#### 6. **Bookings**
- Customer service requests
- Fields:
  - `customer_id`: Requesting customer
  - `provider_id`: Assigned provider
  - `service_id`: Service requested
  - `scheduled_at`: Requested date/time
  - `completed_at`: Completion date/time
  - `total_cost`: Final cost
  - `description`: Work description
  - `notes`: Additional notes
  - `rating`: Customer rating (1-5)
  - `review`: Customer review text
  - `status`: `pending`, `accepted`, `rejected`, `in_progress`, `completed`, `cancelled`

## Database Schema

### Migrations
All migrations are located in `database/migrations/`:

1. **2026_05_05_131057_add_user_type_to_users_table** - Add user type discriminator
2. **2026_05_05_131102_create_services_table** - Service types
3. **2026_05_05_131513_create_providers_table** - Provider profiles
4. **2026_05_05_131522_create_customers_table** - Customer profiles
5. **2026_05_05_131536_create_provider_locations_table** - Service locations
6. **2026_05_05_131537_create_bookings_table** - Booking records

### Relationships

```
User
├── Provider (one-to-one via user_id)
│   ├── Service (one-to-many, reverse)
│   └── ProviderLocation (one-to-many)
│   └── Booking (one-to-many)
└── Customer (one-to-one via user_id)
    └── Booking (one-to-many)

Service
├── Provider (one-to-many)
└── Booking (one-to-many)

Booking
├── Customer (many-to-one)
├── Provider (many-to-one)
└── Service (many-to-one)
```

## Models

Located in `app/Models/`:

- **User.php** - Base authenticatable user
- **Service.php** - Service categories
- **Provider.php** - Service providers
- **Customer.php** - Service customers
- **ProviderLocation.php** - Service locations
- **Booking.php** - Service bookings

### Model Methods

#### Provider
- `isAvailable()`: Check if provider is active

#### Booking
- `isPending()`: Check if booking is pending
- `isAccepted()`: Check if booking is accepted
- `isCompleted()`: Check if booking is completed

## Filament Admin Resources

Located in `app/Filament/Resources/`:

### ServiceResource
- Manage service categories
- Forms: name, icon, description
- Tables: id, name, description, created_at

### ProviderResource
- Manage service providers
- Forms: user_id, service_id, phone, hourly_rate, rating, status, bio
- Tables: id, user.name, service.name, phone, hourly_rate, rating, status, total_bookings
- Filters: status

### CustomerResource
- Manage customers
- Forms: user_id, phone, city, postal_code, address
- Tables: id, user.name, user.email, phone, city, postal_code, created_at

### BookingResource
- Manage bookings
- Forms: customer_id, provider_id, service_id, scheduled_at, completed_at, description, notes, total_cost, rating, review, status
- Tables: id, customer.user.name, provider.user.name, service.name, scheduled_at, total_cost, status, rating
- Filters: status

## Authorization Policies

Located in `app/Policies/`:

### ProviderPolicy
- Admin: can do everything (viewAny, view, create, update, delete)
- Provider: can view/update their own profile
- Customer: no access

### CustomerPolicy
- Admin: can do everything
- Customer: can view/update their own profile
- Others: no access

### BookingPolicy
- Admin: can do everything
- Provider: can view and update bookings assigned to them
- Customer: can view bookings they created
- Provider: can create bookings for customers

## Factories

Located in `database/factories/`:

- **ServiceFactory** - Creates sample services
- **ProviderFactory** - Creates sample providers
- **CustomerFactory** - Creates sample customers
- **ProviderLocationFactory** - Creates sample locations
- **BookingFactory** - Creates sample bookings
  - `completed()` state: Marks booking as completed with rating
  - `accepted()` state: Marks booking as accepted

## Tests

Located in `tests/`:

### Feature Tests

#### Models/ProviderTest
- Tests provider relationships
- Tests provider status checks
- Tests required attributes

#### Models/BookingTest
- Tests booking relationships
- Tests booking status checks
- Tests booking completion with ratings

#### Policies/ProviderPolicyTest
- Tests admin authorization
- Tests provider self-access
- Tests role-based permissions

## Seeding

Run `php artisan db:seed` to populate test data:
- 1 admin user
- 5 services
- 10 providers
- 15 customers
- 30 bookings

## Getting Started

### Installation

```bash
# Install dependencies
composer install
npm install

# Setup environment
cp .env.example .env
php artisan key:generate

# Run migrations
php artisan migrate

# Seed database
php artisan db:seed

# Build assets
npm run build
```

### Running Tests

```bash
# Run all tests
php artisan test --compact

# Run specific test file
php artisan test tests/Feature/Models/ProviderTest.php

# Run with filter
php artisan test --filter=ProviderTest
```

### Development

```bash
# Watch mode
npm run dev

# Format code
vendor/bin/pint

# Start server
php artisan serve
```

## API Authentication

Both Providers and Customers authenticate via the same user system:

### Provider Registration Flow
1. User registers with email/password and `user_type = 'provider'`
2. Provider profile created with service_id, phone, hourly_rate
3. Provider adds location(s) for service areas
4. Admin verifies and activates provider (status = 'active')

### Customer Registration Flow
1. User registers with email/password and `user_type = 'customer'`
2. Customer profile created with contact details and address
3. Customer can immediately request services

### Booking Flow
1. Customer creates booking with selected provider and service
2. Booking status: `pending` (awaiting provider response)
3. Provider accepts or rejects: status changes to `accepted`/`rejected`
4. On completion, customer rates provider (1-5 stars)
5. Provider rating updates based on average of all ratings

## Security

- All endpoints protected by middleware (auth guards: admin, provider, customer)
- Authorization enforced via policies
- Providers limited to one service type
- User types enforce role-based access
- Cascade deletes maintain data integrity

## Performance Considerations

- Use eager loading for relationships to avoid N+1 queries
- Index frequently queried fields (service_id, user_id, status)
- Cache provider ratings and total_bookings
- Paginate booking/provider lists in Filament

## Future Enhancements

- SMS/Email notifications for booking updates
- Real-time location tracking
- Payment processing integration
- Review/rating system improvements
- Admin analytics dashboard
- Customer feedback system
- Provider verification documents
- Insurance/liability tracking
