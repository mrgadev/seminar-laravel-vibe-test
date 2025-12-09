# Plan 06: Spatie Media Library Integration

## Overview
Implement comprehensive file and image management using the Spatie Media Library, allowing users to upload, manage, and organize various types of media files with proper permissions, conversions, and optimizations.

## Current State Analysis
- Spatie Media Library v11.17 is already installed
- Filament Spatie Media Library Plugin v4.3 is already installed
- Media table migration exists (2025_12_09_072541_create_media_table.php)
- Basic media-library.php config file exists
- User model doesn't have media relationships yet
- No media management in Filament resources

## Requirements
1. Configure Spatie Media Library for optimal performance
2. Integrate media library with User model for profile photos
3. Set up media collections and conversions
4. Implement media management in Filament resources
5. Configure proper file storage and security
6. Set up media permissions and access controls

## Implementation Steps

### Step 1: Configure Media Library Settings
- [ ] Update `config/media-library.php` with project-specific settings
- [ ] Configure default disk storage (local, s3, etc.)
- [ ] Set up image optimization and conversion settings
- [ ] Configure file type restrictions and validations
- [ ] Set up temporary URL generation if needed

### Step 2: Set Up File Storage Configuration
- [ ] Configure disks in `config/filesystems.php`
- [ ] Set up local storage for development
- [ ] Configure S3/cloud storage for production
- [ ] Set up proper directory structure
- [ ] Test file storage and retrieval

### Step 3: Enhance User Model for Media
- [ ] Add `HasMedia` trait to User model
- [ ] Define media collections (avatar, documents, etc.)
- [ ] Set up media conversions for different sizes
- [ ] Add custom media methods if needed
- [ ] Test User model media integration

### Step 4: Create Media Collections and Conversions
- [ ] Define avatar collection with multiple sizes
- [ ] Set up document collection for file uploads
- [ ] Configure image optimizations (compression, webp conversion)
- [ ] Set up custom conversions for specific use cases
- [ ] Test all conversions and collections

### Step 5: Integrate with Filament Resources
- [ ] Add media upload fields to User resource
- [ ] Configure media library plugin in AdminPanelProvider
- [ ] Set up media management in other resources
- [ ] Customize media upload interface
- [ ] Test media upload and management

### Step 6: Implement Media Permissions
- [ ] Set up media access controls using filament-shield
- [ ] Configure who can upload/delete media
- [ ] Set up public vs private media access
- [ ] Implement media ownership rules
- [ ] Test permission-based media access

### Step 7: Add File Validation and Security
- [ ] Configure file type restrictions
- [ ] Set up file size limits
- [ ] Implement virus scanning if needed
- [ ] Set up secure file access controls
- [ ] Test file validation and security

### Step 8: Create Media Management Interface
- [ ] Set up dedicated media library resource
- [ ] Configure media browsing and search
- [ ] Add bulk media operations
- [ ] Set up media organization features
- [ ] Test media management interface

### Step 9: Implement Media Conversions and Optimizations
- [ ] Set up automatic image optimizations
- [ ] Configure responsive image generation
- [ ] Set up video/audio conversions if needed
- [ ] Implement lazy loading for images
- [ ] Test all media conversions

### Step 10: Add Media to Other Models
- [ ] Identify other models that need media support
- [ ] Add media traits to relevant models
- [ ] Set up model-specific media collections
- [ ] Configure media relationships
- [ ] Test media integration across models

### Step 11: Set Up Media Backup and Cleanup
- [ ] Configure media backup procedures
- [ ] Set up orphaned media cleanup
- [ ] Implement media archival system
- [ ] Set up media usage reporting
- - [ ] Test backup and cleanup procedures

### Step 12: Configure Media URLs and CDN
- [ ] Set up proper media URL generation
- [ ] Configure CDN integration if needed
- [ ] Set up cache headers for media files
- [ ] Implement media URL security
- [ ] Test media URL generation and access

### Step 13: Add Media to User Profiles
- [ ] Integrate avatar upload in user profile
- [ ] Set up profile photo cropping/resizing
- [ ] Add document uploads to user profiles
- [ ] Configure media privacy settings
- [ ] Test profile media features

### Step 14: Create Media Seeders and Testing
- [ ] Create seeders for sample media files
- [ ] Add test media for development
- [ ] Create tests for media upload/management
- [ ] Test media permissions and access
- [ ] Test media conversions and optimizations

### Step 15: Performance Optimization
- [ ] Optimize media queries and relationships
- [ ] Set up media caching strategies
- [ ] Configure lazy loading for images
- [ ] Optimize media storage and retrieval
- [ ] Test performance improvements

### Step 16: Documentation and Training
- [ ] Document media library usage
- [ ] Create user guide for media management
- [ ] Document media collection definitions
- [ ] Train team on media management features
- [ ] Create troubleshooting guide

## Files to Modify/Create
- `app/Models/User.php` - Add HasMedia trait and collections
- `app/Models/[OtherModels].php` - Add media to other models
- `app/Providers/Filament/AdminPanelProvider.php` - Media plugin configuration
- `config/media-library.php` - Media library configuration
- `config/filesystems.php` - Storage configuration
- `app/Filament/Resources/UserResource.php` - Add media fields
- `app/Filament/Resources/MediaResource.php` - Media management
- `database/seeders/MediaSeeder.php` - Media seeders
- `tests/Feature/` - Media management tests

## Dependencies Required
- Already installed: `spatie/laravel-medialibrary` v11.17
- Already installed: `filament/spatie-laravel-media-library-plugin` v4.3
- May need: `intervention/image` for image processing
- May need: league/flysystem-aws-s3-v3 for S3 storage

## Configuration Files
- `config/media-library.php` - Main media library configuration
- `config/filesystems.php` - Storage disk configuration
- `app/Providers/Filament/AdminPanelProvider.php` - Panel plugin setup

## Database Changes
- Media table already exists (2025_12_09_072541_create_media_table.php)
- May need to add model-specific media pivot tables
- Possible indexes for performance optimization

## Media Collections to Implement
```
User Media:
- avatar: Profile pictures (100x100, 200x200, 400x400)
- documents: PDFs, Word docs, spreadsheets
- images: General image uploads
- videos: Video files if needed

General Media:
- banners: Site banners and headers
- logos: Company/organization logos
- gallery: Image galleries
- downloads: Downloadable files
```

## Testing Requirements
- Test media upload for different file types
- Test media conversions and optimizations
- Test media permissions and access controls
- Test media management interface
- Test media URL generation and security
- Test media backup and cleanup
- Test performance with large media files
- Test integration with other models

## Success Criteria
1. Users can upload and manage media files easily
2. Image conversions work properly with different sizes
3. Media permissions prevent unauthorized access
4. File security measures prevent malicious uploads
5. Media management interface is intuitive
6. Performance is optimized for large media files
7. Integration with other models works seamlessly
8. Backup and cleanup procedures work effectively

## Performance Considerations
```
Optimizations:
- Image compression and resizing
- WebP format conversion for better compression
- Lazy loading for images
- CDN integration for faster delivery
- Proper caching headers
- Optimized database queries for media relationships

Storage Strategy:
- Local storage for development
- Cloud storage (S3) for production
- Separate disks for different media types
- Automatic cleanup of temporary files
- Backup procedures for important media
```

## Security Measures
```
File Security:
- File type validation and restrictions
- File size limits
- Virus scanning for uploads
- Secure file access controls
- Prevention of directory traversal

Access Control:
- Permission-based media access
- Public vs private media distinctions
- User ownership verification
- Secure media URL generation
- Audit logging for media operations
```

## Potential Issues & Solutions
- **Large file uploads**: Implement chunked uploads and progress indicators
- **Image processing timeouts**: Configure appropriate timeouts and memory limits
- **Storage space issues**: Implement automatic cleanup and archiving
- **Permission conflicts**: Clear permission hierarchy and ownership rules
- **CDN integration complexity**: Gradual rollout and proper testing

## Timeline Estimate
- **Basic setup with user avatars**: 6-10 hours
- **Full media library integration**: 12-20 hours
- **With advanced features and optimization**: 18-30 hours

## Best Practices
- Use appropriate file formats and compression
- Implement proper caching strategies
- Set up monitoring for storage usage
- Regular cleanup of unused media files
- Backup important media files
- Document media collection purposes and usage
- Test with various file types and sizes
- Monitor performance impact on application

## Integration with Other Plans
- **Plan 01 (Authentication)**: Profile photos for user registration
- **Plan 02 (RBAC)**: Media permissions and access controls
- **Plan 03 (User Profiles)**: Avatar and document uploads
- **Plan 05 (Social Login)**: Profile picture synchronization
- **Other Resources**: Media support for blog posts, products, etc.
