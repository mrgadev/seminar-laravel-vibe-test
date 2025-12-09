# Plan 02: Role-Based Access Control with Filament Shield

## Overview
Implement comprehensive role-based access control (RBAC) using the filament-shield package to manage user permissions and roles within the Filament admin panel.

## Current State Analysis
- Spatie Laravel Permission v6.23 is already installed
- Permission tables migration exists (2025_12_09_071328_create_permission_tables.php)
- Basic permission.php config file exists
- User model is basic and doesn't use permission traits
- Filament Shield package is NOT yet installed

## Requirements
1. Install and configure filament-shield package
2. Set up role and permission management in Filament admin
3. Integrate permissions with User model
4. Configure resource permissions
5. Set up default roles and permissions
6. Implement permission-based UI visibility

## Implementation Steps

### Step 1: Install Filament Shield
- [ ] Install filament-shield package via Composer
- [ ] Publish filament-shield configuration
- [ ] Update AdminPanelProvider to include filament-shield plugin
- [ ] Run any required migrations
- [ ] Test basic installation

### Step 2: Configure Filament Shield
- [ ] Update `config/shield.php` with project-specific settings
- [ ] Configure which resources/permissions to generate
- [ ] Set up role and permission display names
- [ ] Configure any custom permissions needed
- [ ] Test configuration

### Step 3: Update User Model
- [ ] Add `HasRoles` trait to User model
- [ ] Implement any required interfaces
- [ ] Update User model methods for permissions
- [ ] Add any custom permission methods if needed
- [ ] Test User model integration

### Step 4: Generate Default Permissions
- [ ] Run filament-shield generate command
- [ ] Review generated permissions for all resources
- [ ] Customize permissions if needed
- [ ] Create custom permissions for any special functionality
- [ ] Verify permission generation

### Step 5: Create Default Roles
- [ ] Create Super Admin role with all permissions
- [ ] Create Admin role with most permissions
- [ ] Create User role with basic permissions
- [ ] Create any other custom roles needed
- [ ] Assign roles to test users

### Step 6: Integrate with Filament Resources
- [ ] Update all Filament resources to use permission policies
- [ ] Add permission checks to resource actions
- [ ] Configure which users can access which resources
- [ ] Test resource-level permissions
- [ ] Verify UI elements show/hide based on permissions

### Step 7: Set Up Permission Management UI
- [ ] Configure the shield resources in admin panel
- [ ] Test role and permission management interface
- [ ] Ensure only authorized users can manage permissions
- [ ] Customize the permission management UI if needed
- [ ] Test all permission management features

### Step 8: Add Permission Middleware
- [ ] Configure any custom middleware needed
- [ ] Add permission checks to routes if needed
- [ ] Test middleware integration
- [ ] Ensure proper error handling for denied permissions

### Step 9: Create Seeders for Roles/Permissions
- [ ] Create seeder for default roles
- [ ] Create seeder for default permissions
- [ ] Create seeder for default role assignments
- [ ] Test seeders in fresh database
- [ ] Document the seeder process

### Step 10: Add Testing for Permissions
- [ ] Create tests for role assignments
- [ ] Create tests for permission checks
- [ ] Create tests for resource access control
- [ ] Create tests for UI visibility based on permissions
- [ ] Test all permission scenarios

### Step 11: Documentation and Training
- [ ] Document the permission structure
- [ ] Create user guide for permission management
- [ ] Document how to add new permissions
- [ ] Train team on permission management

## Files to Modify/Create
- `composer.json` - Add filament-shield dependency
- `app/Providers/Filament/AdminPanelProvider.php` - Add shield plugin
- `app/Models/User.php` - Add HasRoles trait
- `config/shield.php` - Shield configuration
- `database/seeders/` - Role/permission seeders
- `tests/Feature/` - Permission tests

## Dependencies Required
- `bezhansalleh/filament-shield` - Filament Shield package
- Already has: `spatie/laravel-permission` v6.23

## Configuration Files
- `config/shield.php` - Main shield configuration
- `config/permission.php` - Already exists, may need updates
- `app/Providers/Filament/AdminPanelProvider.php` - Panel configuration

## Database Changes
- No new migrations needed (permission tables already exist)
- Seeders for default roles and permissions
- Possible updates to users table for role assignments

## Testing Requirements
- Test role creation and assignment
- Test permission inheritance
- Test resource access control
- Test UI element visibility
- Test permission management interface
- Test custom permissions

## Success Criteria
1. Super Admin can manage all aspects of the system
2. Admin users can manage most content but not system settings
3. Regular users have limited access appropriate to their role
4. Permission management UI is intuitive and functional
5. All resources properly enforce permissions
6. UI elements show/hide based on user permissions
7. Tests cover all permission scenarios

## Permission Structure Example
```
Roles:
- Super Admin: All permissions
- Admin: All content permissions, no system settings
- Editor: Create/edit own content, view others
- Viewer: View only permissions

Resource Permissions:
- User Resource: view_any, view, create, update, delete, restore, force_delete
- Post Resource: view_any, view, create, update, delete, restore, force_delete
- Settings: view, update (admin+ only)
```

## Potential Issues & Solutions
- **Permission caching issues**: Clear cache when permissions change
- **Role hierarchy conflicts**: Define clear role hierarchy rules
- **Performance issues**: Optimize permission queries
- **UI inconsistency**: Ensure all components check permissions
- **Permission drift**: Regular audits of permission assignments

## Timeline Estimate
- **Basic setup**: 4-6 hours
- **Full integration**: 8-12 hours
- **With customization and testing**: 12-20 hours

## Security Considerations
- Ensure permission checks are never bypassed
- Implement audit logging for permission changes
- Regular permission audits
- Secure default permissions
- Proper error handling for denied access
