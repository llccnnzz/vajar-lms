# Teaching Materials Feature Analysis

## Overview
The Teaching Materials feature is a comprehensive content management system for educational resources within the e-learning platform. It allows teachers to upload, organize, and share various types of learning materials with students.

## Core Architecture

### Database Structure
The `teaching_materials` table supports multiple content types:

```sql
- id (Primary Key)
- course_id (Foreign Key to courses)
- core_competence_id (Foreign Key to core_competences)
- basic_competence_id (Foreign Key to basic_competences)
- type (enum: 'file', 'image', 'video', 'audio', 'youtube', 'article')
- attachment (string) - File path or URL
- name (string) - Material name
- description (tinyText, nullable) - Material description
- is_share (boolean) - Share with students flag
- timestamps
```

### Model Relationships
- **TeachingMaterial** belongs to **Course**, **CoreCompetence**, **BasicCompetence**
- **Course** has many **TeachingMaterial**s
- **CoreCompetence** has many **TeachingMaterial**s
- **BasicCompetence** has many **TeachingMaterial**s

## Content Types & File Management

### 1. File Types (Local Storage)
**Storage Location**: `public/storages/teaching-materials/`
- **File**: General documents (PDF, DOC, etc.)
- **Image**: Image files (JPG, PNG, GIF, etc.)
- **Video**: Video files (MP4, 3GP, MKV, etc.)
- **Audio**: Audio files (MP3, WAV, etc.)

### 2. Link Types (External URLs)
- **YouTube**: YouTube video links
- **Article**: External article links

### File Upload System
- **Random Naming**: `bahan_ajar_{random_string}.{extension}`
- **Validation**: Type-specific file validation
- **Storage**: Organized in dedicated directory
- **Cleanup**: Automatic file deletion on material removal

## Key Features

### 1. Material Management
- **Multi-format Support**: 6 different content types
- **Competence Mapping**: Links to curriculum standards
- **Share Control**: Optional sharing with students
- **File Organization**: Automatic file management
- **Description Support**: Rich material descriptions

### 2. Content Type Handling
```php
const ATTACHMENT_FILE_TYPE = [
    'file' => ['file', 'image', 'video', 'audio'],
    'link' => ['youtube', 'article']
];
```

### 3. Notification System
- **Automatic Notifications**: When materials are shared
- **Student Targeting**: Notifications sent to all students in class
- **Real-time Updates**: Immediate notification delivery

### 4. Permission System
- `read-teaching-materials` - View materials
- `create-teaching-materials` - Create materials
- `update-teaching-materials` - Edit materials
- `delete-teaching-materials` - Delete materials

## Controller Methods

### Core CRUD Operations
- `index()` - Display materials list
- `getData()` - DataTable data source
- `store()` - Create new material
- `show()` - Get material details
- `update()` - Update existing material
- `destroy()` - Delete material

### File Management
- `uploadTeachingMaterial()` - Handle file uploads
- **File Validation**: Type-specific validation rules
- **File Cleanup**: Automatic deletion of old files
- **Path Management**: Consistent file path handling

## Frontend Implementation

### SPA Integration
- Uses AJAX layout for seamless navigation
- DataTable with server-side processing
- Modal-based forms for create/edit operations
- Real-time form validation

### Key Components
- **Materials List**: DataTable with action buttons
- **Create/Edit Modal**: Dynamic form based on content type
- **File Upload**: Dropify integration for file handling
- **Type Selection**: Dynamic form field switching

### JavaScript Module (`mod_teaching_material.js`)
- **Type Dictionary**: Categorizes content types
- **Dynamic Forms**: Switches between file upload and link input
- **File Display**: Different icons for different content types
- **Edit Functionality**: Pre-populates form fields

## Content Type Workflow

### File Upload Workflow
1. **Select Type**: Choose content type (file, image, video, audio)
2. **Upload File**: Use file input with validation
3. **File Processing**: Automatic naming and storage
4. **Database Entry**: Store file path and metadata

### Link Content Workflow
1. **Select Type**: Choose content type (youtube, article)
2. **Enter URL**: Input external link
3. **Validation**: URL format validation
4. **Database Entry**: Store URL and metadata

## File Storage System

### Directory Structure
```
public/storages/teaching-materials/
├── bahan_ajar_xUiGBtGpWfn6vC0.pdf
├── bahan_ajar_rC6iFunDzUGOpbB.mp3
├── bahan_ajar_h7iG3l8LcmezFoG.mp4
├── bahan_ajar_7cb1bm9dxmjVirO.mp3
├── bahan_ajar_CrehYzZD2QJS7Da.jpg
└── bahan_ajar_4pBIbPRVzeaLWmx.xlsx
```

### File Naming Convention
- **Format**: `bahan_ajar_{random_string}.{extension}`
- **Random String**: 15 characters for uniqueness
- **Extension**: Preserved from original file

## Validation System

### Request Validation
- **TeachingMaterialRequest**: Create validation
- **TeachingMaterialUpdateRequest**: Update validation
- **Type-specific Rules**: Different validation per content type

### File Validation Rules
```php
case 'image':
    return ['mimes:jpg,jpeg,png,bmp,gif', 'max:10000'];
case 'video':
    return ['mimes:mp4,3gp,mkv,vlc'];
case 'audio':
    return ['mimes:mp3,mp4,wav,avi'];
```

## Integration Points

### Notification System
- **Automatic Notifications**: When materials are shared
- **Student Targeting**: Class-wide notifications
- **Real-time Delivery**: Immediate notification system

### Competence System
- **Core Competence**: Links to main competencies
- **Basic Competence**: Links to specific competencies
- **Curriculum Alignment**: Ensures educational standards

### Course Integration
- **Course-specific Materials**: Materials tied to specific courses
- **Class Management**: Materials accessible to class students
- **Teacher Control**: Full material management capabilities

## Key Insights

### Strengths
1. **Multi-format Support**: Handles 6 different content types
2. **Flexible Storage**: Both local files and external links
3. **Competence Mapping**: Links to curriculum standards
4. **Share Control**: Optional student sharing
5. **File Management**: Automatic file handling and cleanup
6. **Notification System**: Real-time student notifications

### Technical Considerations
1. **File Security**: Random naming prevents direct access
2. **Storage Management**: Automatic cleanup of deleted materials
3. **Validation**: Type-specific file validation
4. **Performance**: Efficient file handling and storage
5. **User Experience**: Dynamic form switching based on content type

### Content Type Differences
- **File Types**: Require file upload with validation
- **Link Types**: Require URL input with format validation
- **Display**: Different icons and handling for each type
- **Storage**: Local files vs external URLs

## Workflow

### Teacher Workflow
1. **Create Material**: Select type and upload/enter content
2. **Set Competence**: Link to curriculum standards
3. **Configure Sharing**: Choose to share with students
4. **Add Description**: Provide material context
5. **Manage Materials**: Edit, update, or delete as needed

### Student Workflow
1. **Receive Notification**: Get notified of new shared materials
2. **Access Materials**: View materials through course interface
3. **Download/View**: Access files or external links
4. **Track Progress**: Monitor learning materials

This teaching materials feature provides a robust, flexible system for managing educational content with comprehensive file handling, curriculum integration, and student notification capabilities.
