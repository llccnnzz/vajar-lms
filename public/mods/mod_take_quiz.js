/**
 * Take Quiz Module
 * Handles real-time answer saving and quiz functionality
 */

// Prevent multiple initializations
if (typeof window.takeQuizInitialized === 'undefined') {
    window.takeQuizInitialized = true;

// Get quiz and attempt IDs from URL or data attributes
function getQuizId() {
    const path = window.location.pathname;
    const match = path.match(/\/quiz\/([^\/]+)\/take\/([^\/]+)/);
    return match ? match[1] : null;
}

function getAttemptId() {
    const path = window.location.pathname;
    const match = path.match(/\/quiz\/([^\/]+)\/take\/([^\/]+)/);
    return match ? match[2] : null;
}

// Initialize quiz functionality
function initTakeQuiz() {
    // Bind change events to all form inputs
    bindAnswerEvents();

    // Load any previously saved answers
    loadSavedAnswers();

    // Start auto-save interval
    startAutoSave();
}

// Bind change events to form inputs
function bindAnswerEvents() {
    // Radio buttons (single choice)
    document.querySelectorAll('input[type="radio"]').forEach(radio => {
        radio.addEventListener('change', function() {
            if (this.checked) {
                saveAnswer(this);
            }
        });
    });

    // Checkboxes (multiple choice)
    document.querySelectorAll('input[type="checkbox"]').forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            saveAnswer(this);
        });
    });

    // Text areas (essay questions)
    document.querySelectorAll('textarea').forEach(textarea => {
        textarea.addEventListener('input', function() {
            saveAnswer(this);
        });
    });

    // File inputs (image uploads)
    document.querySelectorAll('input[type="file"]').forEach(fileInput => {
        fileInput.addEventListener('change', function() {
            saveAnswer(this);
        });
    });
}

// Save individual answer via AJAX
function saveAnswer(input) {
    const quizId = getQuizId();
    const attemptId = getAttemptId();

    if (!quizId || !attemptId) {
        console.error('Quiz ID or Attempt ID not found');
        return;
    }

    // Extract question ID from input name
    const nameMatch = input.name.match(/answers\[(\d+)\]/);
    if (!nameMatch) return;

    const questionId = nameMatch[1];

    // Prepare form data
    const formData = new FormData();
    formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
    formData.append('question_id', questionId);

    // Handle different input types
    if (input.type === 'radio') {
        if (input.checked) {
            formData.append('option_id', input.value);
        }
    } else if (input.type === 'checkbox') {
        // Get all checked checkboxes for this question
        const questionInputs = document.querySelectorAll(`input[name*="[${questionId}]"][type="checkbox"]`);
        const checkedValues = Array.from(questionInputs)
            .filter(cb => cb.checked)
            .map(cb => cb.value);

        checkedValues.forEach(value => {
            formData.append('option_ids[]', value);
        });
    } else if (input.type === 'textarea') {
        formData.append('text', input.value);
    } else if (input.type === 'file') {
        if (input.files.length > 0) {
            formData.append('image', input.files[0]);
        }
    }

    // Send AJAX request
    fetch(`/student/quiz/${quizId}/attempt/${attemptId}/save-answer`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Silent success - no feedback needed
        } else {
            alert('Gagal menyimpan jawaban: ' + (data.message || 'Terjadi kesalahan'));
        }
    })
    .catch(error => {
        console.error('Error saving answer:', error);
        alert('Gagal menyimpan jawaban. Silakan coba lagi.');
    });
}


// Load previously saved answers
function loadSavedAnswers() {
    const quizId = getQuizId();
    const attemptId = getAttemptId();

    if (!quizId || !attemptId) {
        return;
    }

    fetch(`/student/quiz/${quizId}/attempt/${attemptId}/get-answers`, {
        method: 'GET',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success && data.answers) {
            // Restore answers
            Object.entries(data.answers).forEach(([questionId, answerData]) => {
                restoreAnswer(questionId, answerData);
            });
        }
    })
    .catch(error => {
        console.error('Error loading saved answers:', error);
    });
}

// Restore individual answer
function restoreAnswer(questionId, answerData) {
    // Handle radio buttons
    if (answerData.option_id) {
        const radio = document.querySelector(`input[name="answers[${questionId}][option_id]"][value="${answerData.option_id}"]`);
        if (radio) {
            radio.checked = true;
        }
    }

    // Handle checkboxes
    if (answerData.option_ids && answerData.option_ids.length > 0) {
        answerData.option_ids.forEach(optionId => {
            const checkbox = document.querySelector(`input[name="answers[${questionId}][option_ids][]"][value="${optionId}"]`);
            if (checkbox) {
                checkbox.checked = true;
            }
        });
    }

    // Handle text answers
    if (answerData.text) {
        const textarea = document.querySelector(`textarea[name="answers[${questionId}][text]"]`);
        if (textarea) {
            textarea.value = answerData.text;
        }
    }

    // Handle image answers (show filename if exists)
    if (answerData.image_filename) {
        const fileInput = document.querySelector(`input[name="answers[${questionId}][image]"]`);
        if (fileInput) {
            // Show that file was previously uploaded
            const fileLabel = fileInput.nextElementSibling || fileInput.parentNode.querySelector('label');
            if (fileLabel) {
                const existingIndicator = fileLabel.querySelector('.file-uploaded');
                if (!existingIndicator) {
                    const indicator = document.createElement('small');
                    indicator.className = 'file-uploaded text-success';
                    indicator.innerHTML = `<i class="bx bx-check"></i> File: ${answerData.image_filename}`;
                    fileLabel.appendChild(indicator);
                }
            }
        }
    }
}

// Auto-save functionality (backup)
let autoSaveInterval;

function startAutoSave() {
    // Auto-save every 30 seconds as backup
    autoSaveInterval = setInterval(function() {
        saveAllAnswers();
    }, 30000);
}

function stopAutoSave() {
    if (autoSaveInterval) {
        clearInterval(autoSaveInterval);
    }
}

// Save all answers (backup method)
function saveAllAnswers() {
    const quizId = getQuizId();
    const attemptId = getAttemptId();

    if (!quizId || !attemptId) {
        return;
    }

    const formData = new FormData(document.getElementById('quizForm'));
    const answers = {};

    for (let [key, value] of formData.entries()) {
        if (key.startsWith('answers[')) {
            answers[key] = value;
        }
    }

    // Send all answers
    fetch(`/student/quiz/${quizId}/attempt/${attemptId}/save-all-answers`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ answers })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            console.log('All answers saved successfully');
        }
    })
    .catch(error => {
        console.error('Error saving all answers:', error);
    });
}

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    initTakeQuiz();
});

// Also try immediate initialization in case DOM is already loaded
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initTakeQuiz);
} else {
    initTakeQuiz();
}

// Clean up on page unload
window.addEventListener('beforeunload', function() {
    stopAutoSave();
});

} // End of module wrapper
