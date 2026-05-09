# Quick Reference Guide

## File Structure

### Models (`app/Models/`)
```
User.php - Base user with user_type (admin/provider/customer)
Service.php - Service categories
Provider.php - Service providers with service_id (one service per provider)
Customer.php - Service customers
ProviderLocation.php - Geographic service areas
Booking.php - Service bookings with status workflow
```

### Migrations (`database/migrations/`)
```
2026_05_05_131057_add_user_type_to_users_table - User type discriminator
2026_05_05_131102_create_services_table - Service types
2026_05_05_131513_create_providers_table - Provider profiles
2026_05_05_131522_create_customers_table - Customer profiles
2026_05_05_131536_create_provider_locations_table - Service locations
2026_05_05_131537_create_bookings_table - Booking records
```

### Factories (`database/factories/`)
```
ServiceFactory - Create services
ProviderFactory - Create providers with states (inactive, suspended)
CustomerFactory - Create customers
ProviderLocationFactory - Create locations
BookingFactory - Create bookings with states (completed, accepted)
```

### Policies (`app/Policies/`)
```
ProviderPolicy - Admin full access, providers access own profile
CustomerPolicy - Admin full access, customers access own profile
BookingPolicy - Admin full access, providers can manage their bookings
```

### Filament Resources (`app/Filament/Resources/`)
```
Services/ServiceResource - Manage service types
Providers/ProviderResource - Manage providers with filters
Customers/CustomerResource - Manage customers
Bookings/BookingResource - Manage bookings with status filters
```

### Tests (`tests/`)
```
Feature/Models/ProviderTest - Provider relationships & status
Feature/Models/BookingTest - Booking relationships & status
Feature/Policies/ProviderPolicyTest - Authorization tests
```

## Common Commands

### Database
```bash
# Run migrations
php artisan migrate

# Seed test data
php artisan db:seed

# Reset database
php artisan migrate:fresh --seed

# Check migration status
php artisan migrate:status
```

### Testing
```bash
# Run all tests
php artisan test --compact

# Run specific test
php artisan test tests/Feature/Models/ProviderTest.php

# Run with filter
php artisan test --filter=ProviderTest
```

### Code Quality
```bash
# Format code
vendor/bin/pint --dirty

# Check without fixing
vendor/bin/pint --test
```

### Development
```bash
# Start server
php artisan serve

# Artisan tinker
php artisan tinker

# View routes
php artisan route:list
```

## Key Relationships

### One-to-One
- User ↔ Provider (user_type = provider)
- User ↔ Customer (user_type = customer)

### One-to-Many
- Service → Providers (each service can have multiple providers)
- Provider → ProviderLocations
- Provider → Bookings
- Customer → Bookings
- Service → Bookings

### Many-to-One
- Booking → Customer
- Booking → Provider
- Booking → Service

## Authorization Rules

| Action | Admin | Provider | Customer |
|--------|-------|----------|----------|
| View any provider | ✓ | ✗ | ✗ |
| View own provider | ✓ | ✓ | ✗ |
| Create provider | ✓ | ✗ | ✗ |
| Update own provider | ✓ | ✓ | ✗ |
| Delete provider | ✓ | ✗ | ✗ |
| Create booking | ✓ | ✗ | ✓ |
| Accept booking | ✓ | ✓ | ✗ |
| Complete booking | ✓ | ✓ | ✗ |

## Booking Status Workflow

```
pending → accepted → in_progress → completed
       ↘ rejected ↙
```

Alternative paths:
- pending → cancelled
- in_progress → cancelled

## Key Constraints

1. **One Service Per Provider**: Provider can only provide one service type
2. **Service Radius**: Provider specifies service area in each location
3. **Status Control**: Only admin can suspend providers
4. **Rating System**: 1-5 star ratings on completed bookings
5. **Booking Immutability**: Can't modify completed bookings

## Database Indexes

- `users.email` - UNIQUE
- `providers.user_id` - UNIQUE
- `customers.user_id` - UNIQUE
- `provider_locations.provider_id, city, postal_code` - UNIQUE
- `bookings.provider_id`, `bookings.customer_id`, `bookings.status`

## Important Notes

- All timestamps auto-managed (created_at, updated_at)
- Foreign keys cascade on delete
- User authentication via Laravel's built-in system
- Filament admin panel auto-discovered policies
- Factories use proper relationships via factory callbacks
- Tests use RefreshDatabase for isolation
