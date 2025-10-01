# Quiz Feature Execution Plan

## Overview
Implementasi fitur quiz yang dapat mendukung soal dan jawaban berbasis text maupun gambar, dengan akses untuk siswa dan kemampuan guru untuk membuat soal, serta integrasi dengan course system.

## Requirements Analysis

### Functional Requirements
- **Soal Support**: Text dan gambar
- **Jawaban Support**: Text dan gambar  
- **Role Access**: Siswa dapat mengakses, Guru dapat membuat
- **Course Integration**: Quiz dapat ditempelkan ke course
- **Question Types**: Multiple choice, essay, true/false

### Technical Requirements
- **File Upload**: Support untuk gambar soal dan jawaban
- **Permission System**: Role-based access control
- **Database Design**: Relational structure dengan course
- **UI/UX**: User-friendly interface untuk guru dan siswa

## Database Design

### 1. Quiz Table
```sql
CREATE TABLE quizzes (
    id BIGINT PRIMARY KEY,
    course_id BIGINT NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    time_limit INTEGER, -- in minutes
    max_attempts INTEGER DEFAULT 1,
    passing_score DECIMAL(5,2) DEFAULT 70.00,
    is_active BOOLEAN DEFAULT true,
    start_date DATETIME,
    end_date DATETIME,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
);
```

### 2. Questions Table
```sql
CREATE TABLE quiz_questions (
    id BIGINT PRIMARY KEY,
    quiz_id BIGINT NOT NULL,
    question_text TEXT,
    question_image VARCHAR(255),
    question_type ENUM('multiple_choice', 'essay', 'true_false') DEFAULT 'multiple_choice',
    points DECIMAL(5,2) DEFAULT 1.00,
    order_index INTEGER DEFAULT 0,
    is_active BOOLEAN DEFAULT true,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    FOREIGN KEY (quiz_id) REFERENCES quizzes(id) ON DELETE CASCADE
);
```

### 3. Question Options Table
```sql
CREATE TABLE quiz_question_options (
    id BIGINT PRIMARY KEY,
    question_id BIGINT NOT NULL,
    option_text TEXT,
    option_image VARCHAR(255),
    is_correct BOOLEAN DEFAULT false,
    order_index INTEGER DEFAULT 0,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    FOREIGN KEY (question_id) REFERENCES quiz_questions(id) ON DELETE CASCADE
);
```

### 4. Quiz Attempts Table
```sql
CREATE TABLE quiz_attempts (
    id BIGINT PRIMARY KEY,
    quiz_id BIGINT NOT NULL,
    student_id BIGINT NOT NULL,
    started_at DATETIME,
    submitted_at DATETIME,
    score DECIMAL(5,2),
    total_points DECIMAL(5,2),
    percentage DECIMAL(5,2),
    status ENUM('in_progress', 'completed', 'abandoned') DEFAULT 'in_progress',
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    FOREIGN KEY (quiz_id) REFERENCES quizzes(id) ON DELETE CASCADE,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
);
```

### 5. Quiz Answers Table
```sql
CREATE TABLE quiz_answers (
    id BIGINT PRIMARY KEY,
    attempt_id BIGINT NOT NULL,
    question_id BIGINT NOT NULL,
    answer_text TEXT,
    answer_image VARCHAR(255),
    selected_option_id BIGINT,
    points_earned DECIMAL(5,2) DEFAULT 0.00,
    is_correct BOOLEAN DEFAULT false,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    FOREIGN KEY (attempt_id) REFERENCES quiz_attempts(id) ON DELETE CASCADE,
    FOREIGN KEY (question_id) REFERENCES quiz_questions(id) ON DELETE CASCADE,
    FOREIGN KEY (selected_option_id) REFERENCES quiz_question_options(id) ON DELETE SET NULL
);
```

## Model Implementation

### 1. Quiz Model
```php
// app/Models/Quiz.php
class Quiz extends Model
{
    use HasFactory, HasHashid, HashidRouting;
    
    protected $guarded = [];
    protected $appends = ['hashid'];
    
    public function course()
    {
        return $this->belongsTo(Course::class);
    }
    
    public function questions()
    {
        return $this->hasMany(QuizQuestion::class);
    }
    
    public function attempts()
    {
        return $this->hasMany(QuizAttempt::class);
    }
}
```

### 2. QuizQuestion Model
```php
// app/Models/QuizQuestion.php
class QuizQuestion extends Model
{
    use HasFactory, HasHashid, HashidRouting;
    
    protected $guarded = [];
    protected $appends = ['hashid'];
    
    public function quiz()
    {
        return $this->belongsTo(Quiz::class);
    }
    
    public function options()
    {
        return $this->hasMany(QuizQuestionOption::class);
    }
    
    public function answers()
    {
        return $this->hasMany(QuizAnswer::class);
    }
}
```

### 3. Update Course Model
```php
// Add to app/Models/Course.php
public function quizzes()
{
    return $this->hasMany(Quiz::class);
}
```

## Controller Implementation

### 1. Quiz Controller (Teacher)
```php
// app/Http/Controllers/Classroom/Quiz/QuizController.php
class QuizController extends Controller
{
    public function index()
    {
        // List quizzes for course
    }
    
    public function create()
    {
        // Create new quiz form
    }
    
    public function store(QuizRequest $request)
    {
        // Store new quiz
    }
    
    public function show(Quiz $quiz)
    {
        // Show quiz details
    }
    
    public function edit(Quiz $quiz)
    {
        // Edit quiz form
    }
    
    public function update(QuizRequest $request, Quiz $quiz)
    {
        // Update quiz
    }
    
    public function destroy(Quiz $quiz)
    {
        // Delete quiz
    }
}
```

### 2. Quiz Question Controller
```php
// app/Http/Controllers/Classroom/Quiz/QuizQuestionController.php
class QuizQuestionController extends Controller
{
    public function store(QuizQuestionRequest $request)
    {
        // Store question with options
    }
    
    public function update(QuizQuestionRequest $request, QuizQuestion $question)
    {
        // Update question
    }
    
    public function destroy(QuizQuestion $question)
    {
        // Delete question
    }
}
```

### 3. Student Quiz Controller
```php
// app/Http/Controllers/Dashboard/Student/StudentQuizController.php
class StudentQuizController extends Controller
{
    public function index()
    {
        // List available quizzes
    }
    
    public function show(Quiz $quiz)
    {
        // Show quiz for student
    }
    
    public function start(Quiz $quiz)
    {
        // Start quiz attempt
    }
    
    public function submit(QuizSubmissionRequest $request, Quiz $quiz)
    {
        // Submit quiz answers
    }
    
    public function result(QuizAttempt $attempt)
    {
        // Show quiz results
    }
}
```

## Frontend Implementation

### 1. Teacher Interface
- **Quiz Management**: List, create, edit, delete quizzes
- **Question Builder**: Drag-and-drop question creation
- **Image Upload**: Support for question and option images
- **Settings**: Time limit, attempts, passing score

### 2. Student Interface
- **Quiz List**: Available quizzes for course
- **Quiz Taking**: Interactive quiz interface
- **Timer**: Countdown timer for timed quizzes
- **Results**: Score and feedback display

### 3. JavaScript Modules
```javascript
// public/mods/mod_quiz.js - Teacher quiz management
// public/mods/mod_quiz_question.js - Question management
// public/mods/mod_student_quiz.js - Student quiz interface
```

## Permission System

### 1. Add New Permissions
```php
// Add to PermissionSeeder.php
'read-quiz', 'create-quiz', 'update-quiz', 'delete-quiz',
'read-quiz-question', 'create-quiz-question', 'update-quiz-question', 'delete-quiz-question',
'read-student-quiz', 'take-student-quiz', 'view-student-quiz-result'
```

### 2. Role Assignments
- **Teacher**: Full quiz management permissions
- **Student**: Quiz taking and result viewing permissions
- **Administrator**: All quiz permissions

## File Storage

### 1. Storage Structure
```
public/storages/
├── quiz-questions/          # Question images
├── quiz-options/           # Option images  
└── quiz-answers/           # Student answer images
```

### 2. File Upload Handling
- **Validation**: File type, size validation
- **Security**: Secure file upload with proper naming
- **Optimization**: Image compression and resizing

## API Endpoints

### 1. Teacher Endpoints
```
GET    /classroom/{course}/quizzes              # List quizzes
POST   /classroom/{course}/quizzes              # Create quiz
GET    /classroom/{course}/quizzes/{quiz}       # Show quiz
PUT    /classroom/{course}/quizzes/{quiz}        # Update quiz
DELETE /classroom/{course}/quizzes/{quiz}       # Delete quiz

POST   /classroom/{course}/quizzes/{quiz}/questions    # Add question
PUT    /classroom/{course}/quizzes/{quiz}/questions/{question}  # Update question
DELETE /classroom/{course}/quizzes/{quiz}/questions/{question}  # Delete question
```

### 2. Student Endpoints
```
GET    /student/quizzes                         # List available quizzes
GET    /student/quizzes/{quiz}                  # Show quiz details
POST   /student/quizzes/{quiz}/start            # Start quiz attempt
POST   /student/quizzes/{quiz}/submit           # Submit quiz
GET    /student/quiz-attempts/{attempt}         # View results
```

## Implementation Timeline

### Phase 1: Database & Models (Week 1)
- [ ] Create migrations for quiz tables
- [ ] Implement Quiz, QuizQuestion, QuizAttempt models
- [ ] Update Course model with quiz relationship
- [ ] Add permissions to PermissionSeeder

### Phase 2: Teacher Interface (Week 2)
- [ ] Quiz management controller and views
- [ ] Question builder interface
- [ ] Image upload functionality
- [ ] Quiz settings management

### Phase 3: Student Interface (Week 3)
- [ ] Student quiz listing
- [ ] Quiz taking interface
- [ ] Timer implementation
- [ ] Results display

### Phase 4: Testing & Optimization (Week 4)
- [ ] Unit testing for models
- [ ] Feature testing for controllers
- [ ] Performance optimization
- [ ] Security testing

## Technical Considerations

### 1. Performance
- **Database Indexing**: Proper indexes for quiz queries
- **Caching**: Cache quiz data for better performance
- **Pagination**: Implement pagination for large quiz lists

### 2. Security
- **File Upload Security**: Validate and sanitize uploaded files
- **Quiz Access Control**: Ensure students can only access assigned quizzes
- **Answer Protection**: Prevent answer manipulation

### 3. User Experience
- **Auto-save**: Auto-save student answers
- **Responsive Design**: Mobile-friendly interface
- **Accessibility**: Screen reader compatibility

### 4. Scalability
- **Database Optimization**: Efficient queries for large datasets
- **File Storage**: Scalable file storage solution
- **Caching Strategy**: Redis for session management

## Success Metrics

### 1. Functional Metrics
- Quiz creation and management functionality
- Student quiz taking experience
- Image upload and display
- Timer and auto-submit features

### 2. Performance Metrics
- Page load time < 3 seconds
- File upload time < 5 seconds
- Database query optimization
- Memory usage optimization

### 3. User Experience Metrics
- Teacher satisfaction with quiz creation
- Student engagement with quizzes
- Error rates and bug reports
- User feedback and suggestions

## Risk Mitigation

### 1. Technical Risks
- **File Upload Issues**: Implement proper validation and security
- **Performance Problems**: Database optimization and caching
- **Browser Compatibility**: Cross-browser testing

### 2. User Experience Risks
- **Complex Interface**: User testing and feedback
- **Mobile Responsiveness**: Mobile-first design approach
- **Accessibility**: WCAG compliance testing

### 3. Security Risks
- **File Upload Security**: Comprehensive validation
- **Data Protection**: Secure storage and transmission
- **Access Control**: Proper permission implementation
