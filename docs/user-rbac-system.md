# User & RBAC System Documentation

## Overview
Sistem user dan Role-Based Access Control (RBAC) dalam aplikasi e-learning menggunakan polymorphic relationship dengan Laravel Spatie Permission package.

## User Architecture

### Polymorphic User System
Aplikasi menggunakan polymorphic relationship untuk sistem user:

```php
// Users table structure
- userable_type (string) - Model class (Student/Teacher)
- userable_id (unsignedBigInteger) - ID dari model terkait
- name, email, username, password - Authentication data
- chat_channel, last_login, is_online, is_active - Status tracking
```

### User Types
- **Students**: Data akademik siswa dengan relasi ke `majors`
- **Teachers**: Data guru dengan relasi ke `positions`
- **Administrator**: User khusus untuk admin sistem
- **Developer**: User khusus untuk development

## RBAC System

### Role Hierarchy
```
Developer (Super Admin)
├── Administrator (System Admin)
├── Guru (Teacher)
└── Siswa (Student)
```

### Role Definitions

#### Developer Role
- **Full System Access**: Semua permission tersedia
- **Special Permissions**: `change-permissions`, `read-roles`
- **System Management**: User management, settings, permissions

#### Administrator Role
- **System Management**: User, major, class, subject management
- **Academic Management**: Study years, student classes, announcements
- **System Settings**: Settings, holiday settings, WA gateway
- **Reports**: School present, class attendance, semester assessment

#### Guru (Teacher) Role
- **Classroom Management**: Teaching materials, lesson plans, video conferences
- **Student Management**: Student incidents, class lists, attendance
- **Assessment**: Knowledge, skill, dan semester assessments
- **Communication**: Broadcast WA, basic competence management

#### Siswa (Student) Role
- **Learning Access**: Video conference participation, assignment submission
- **Profile Management**: Update profile, view class details
- **Assignment Submission**: Knowledge dan skill assignments
- **Dashboard Access**: Student-specific dashboard features

## Permission System

### Permission Categories

#### Dashboard Permissions
- `read-dashboard` - Access to dashboard

#### User Management
- `read-users`, `create-users`, `update-users`, `delete-users`

#### Academic Management
- **Majors**: `read-majors`, `create-majors`, `update-majors`, `delete-majors`
- **Class Groups**: `read-class-groups`, `create-class-groups`, `update-class-groups`, `delete-class-groups`
- **Study Years**: `read-study-years`, `create-study-years`, `update-study-years`, `delete-study-years`
- **Subjects**: `read-subjects`, `create-subjects`, `update-subjects`, `delete-subjects`

#### Teacher-Specific Permissions
- **Teaching Materials**: `read-teaching-materials`, `create-teaching-materials`, `update-teaching-materials`, `delete-teaching-materials`
- **Video Conference**: `read-video-conference`, `create-video-conference`, `update-video-conference`, `delete-video-conference`, `join-video-conference`
- **Assessment**: `read-teacher-skill-assessment`, `read-teacher-knowledge-assessment`, `read-teacher-semester-assessment`

#### Student-Specific Permissions
- **Dashboard**: `read-student-dashboard-class-detail`, `create-student-dashboard-class-detail`
- **Profile**: `read-student-dashboard-update-profile`, `update-student-dashboard-update-profile`
- **Assignments**: `read-student-dashboard-assignment`, `create-student-dashboard-assignment`

### Database Tables
- `permissions` - Master permission data
- `roles` - Role definitions
- `model_has_permissions` - Direct user permissions
- `model_has_roles` - User role assignments
- `role_has_permissions` - Role-permission mappings

## Implementation

### Permission Checking
```php
// In controllers
@can('read-users')
@can('create-teacher')
@can('update-class-groups')

// In JavaScript
if (userPermissions.includes('update-class-groups')) {
    // Show edit button
}
```

### Default Users
- **Developer**: `root@gmail.com` / `root` (password: `root`)
- **Administrator**: `admin@gmail.com` / `admin` (password: `admin`)

### Sample Data
- **Teachers**: Suyono, Edy Pramono, Rina Indrawati, Sri Rahayu
- **Students**: Ridho Pijak Imana, Sindy Rahayu, Dimas Anggara, Edy Saputra, Niki Lestari, Riko Dermawan

## Security Features

### Access Control
- **Role-based routing**: Different routes for different roles
- **Permission-based UI**: UI elements shown based on permissions
- **Middleware protection**: Route-level access control
- **API protection**: Permission checks in API endpoints

### Data Security
- **Hashids**: Secure ID encoding for URLs
- **Soft Deletes**: Data integrity with soft deletion
- **Foreign Key Constraints**: Referential integrity
- **Status Management**: Active/inactive user management

## Benefits

### Scalability
- **Modular Permissions**: Easy to add new permissions
- **Role Inheritance**: Hierarchical permission system
- **Flexible Assignment**: Direct user permissions possible

### Security
- **Least Privilege**: Users only get necessary permissions
- **Role Separation**: Clear separation of responsibilities
- **Audit Trail**: Permission changes are trackable

### Maintainability
- **Centralized Management**: All permissions in one place
- **Consistent Implementation**: Standardized permission checking
- **Easy Updates**: Role changes affect all users automatically
