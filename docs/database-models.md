# Database Models & Relationships

## Core Models Structure

### User Model ([app/Models/User.php](mdc:app/Models/User.php))
- Polymorphic relationship with Student/Teacher
- Uses `HasRoles` trait for permission system
- Uses `HasHashid` for secure URL generation
- Key relationships: `userable()`, `notification()`

### Student Model ([app/Models/Student.php](mdc:app/Models/Student.php))
- Belongs to Major
- Has many StudentClass, StudentIncident, Assessments
- Uses SoftDeletes for data integrity
- Key relationships: `major()`, `studentClass()`, `user()`

### Teacher Model ([app/Models/Teacher.php](mdc:app/Models/Teacher.php))
- Belongs to Position
- Has many Courses
- Key relationships: `position()`, `course()`

### Course Model ([app/Models/Course.php](mdc:app/Models/Course.php))
- Belongs to ClassGroup, Teacher, Subject, StudyYear
- Has many BasicCompetence, TeachingMaterial, Assignments
- Key relationships: `classGroup()`, `teacher()`, `subject()`, `studyYear()`

## Database Relationships

### Academic Structure
```
StudyYear -> ClassGroup -> StudentClass -> Student
StudyYear -> Course -> Assignment -> Assessment
Teacher -> Course -> VideoConference
```

### Assessment Flow
```
Course -> Assignment -> KnowledgeAssessment/SkillAssessment
Student -> SemesterAssessment
```

### Attendance System
```
Course -> Attendance
Student -> Attendance
```

## Migration Guidelines
- Always use proper foreign key constraints
- Implement cascade/restrict appropriately
- Use timestamps for audit trails
- Implement soft deletes where needed
- Use enum for status fields
- **ALWAYS use English naming for all tables, columns, and fields**
- Use snake_case for column names (e.g., `user_id`, `created_at`)
- Use plural names for tables (e.g., `users`, `students`, `courses`)
- Use singular names for models (e.g., `User`, `Student`, `Course`)

## Model Best Practices
- Define fillable/guarded properties
- Use accessors/mutators for data transformation
- Implement proper relationships
- Use Hashids for secure URLs
- For HasHashid and HashidRouting traits, use this library:
```php
use Mtvs\EloquentHashids\HasHashid;
use Mtvs\EloquentHashids\HashidRouting;
```
- Implement soft deletes for data integrity
- **ALWAYS use English naming for all properties, methods, and relationships**
- Use camelCase for method names (e.g., `getFullName()`, `hasPermission()`)
- Use snake_case for database attributes (e.g., `user_id`, `created_at`)
- Use descriptive English names for all variables and functions

## Key Relationships to Remember
- User polymorphic to Student/Teacher
- Course belongs to ClassGroup, Teacher, Subject
- Assignment belongs to Course
- Student has many Assessments
- Teacher has many Courses
- ClassGroup has many Students through StudentClass

## Hashids Implementation Guidelines

### Model Setup
All models that need secure URL generation should implement Hashids:

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Mtvs\EloquentHashids\HasHashid;
use Mtvs\EloquentHashids\HashidRouting;

class YourModel extends Model
{
    use HasFactory, HasHashid, HashidRouting;

    protected $guarded = [];
    protected $appends = ['hashid'];

    protected $casts = [
        'points_earned' => 'decimal:2',
        'is_correct' => 'boolean',
    ];
}
```

### Controller Implementation
When handling requests with Hashids, always decode them properly:

```php
<?php

namespace App\Http\Controllers;

use Vinkla\Hashids\Facades\Hashids;

class YourController extends Controller
{
    public function update(Request $request, Model $model)
    {
        $request->validate([
            'item_id' => 'required', // Don't use exists validation with Hashids
            'other_field' => 'required|string',
        ]);

        // Decode Hashid to get actual ID
        $item = $model->items()->findOrFail(Hashids::decode($request->item_id)[0]);
        
        // Update the item
        $item->update($request->validated());

        return response()->json([
            'message' => 'Data berhasil diperbarui'
        ]);
    }
}
```

### Frontend Implementation
When sending Hashids from frontend, use the hashid property:

```javascript
// Correct way to get Hashid from data attributes
const itemId = $(this).data('item-id'); // This should contain the Hashid
const actualId = $(this).data('id'); // This contains the raw ID

// Send Hashid in AJAX requests
$.ajax({
    url: '/api/update',
    method: 'POST',
    data: {
        _token: $('meta[name="csrf-token"]').attr('content'),
        item_id: itemId, // Use Hashid, not raw ID
        other_data: value
    }
});
```

### Validation Rules
When using Hashids, adjust validation rules:

```php
// ❌ WRONG - Don't use exists validation with Hashids
'answer_id' => 'required|exists:quiz_answers,id'

// ✅ CORRECT - Use simple required validation
'answer_id' => 'required'
```

### Security Benefits
- **URL Safety**: Hashids are URL-safe and don't expose database IDs
- **Security**: Prevents enumeration attacks on sequential IDs
- **Privacy**: Hides actual database structure from users
- **Reversibility**: Can be decoded back to original ID when needed

### Best Practices
1. **Always use Hashids for public-facing URLs**
2. **Decode Hashids in controllers, not in models**
3. **Don't use exists validation with Hashid fields**
4. **Include hashid in model appends array**
5. **Use proper error handling for invalid Hashids**
6. **Test Hashid encoding/decoding thoroughly**

### Error Handling
Handle invalid Hashids gracefully:

```php
try {
    $decodedId = Hashids::decode($request->item_id)[0];
    $item = $model->items()->findOrFail($decodedId);
} catch (\Exception $e) {
    return response()->json([
        'message' => 'Invalid item ID'
    ], 400);
}
```

### Testing Hashids
Always test Hashid functionality:

```php
// Test encoding
$hashid = $model->hashid;
$this->assertNotEmpty($hashid);

// Test decoding
$decoded = Hashids::decode($hashid);
$this->assertEquals($model->id, $decoded[0]);
```
