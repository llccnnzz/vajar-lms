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

// Timer functionality
let timerInterval = null;
let timerStarted = false;
let isSubmitting = false;

function initTimer() {
    // Don't init timer if already submitting
    if (isSubmitting) return;
    const timerElement = document.getElementById('timer');
    if (!timerElement) return;

    const timeLimit = parseInt(timerElement.getAttribute('data-time-limit')) || 0;
    const startedAt = parseInt(timerElement.getAttribute('data-started-at')) || 0;

    if (!timeLimit || !startedAt) return;

    // Clear existing timer if any
    if (timerInterval) {
        clearInterval(timerInterval);
        timerInterval = null;
    }

    function updateTimer() {
        const now = Math.floor(Date.now() / 1000);
        const elapsed = now - startedAt;
        const timeLeft = Math.max(0, timeLimit - elapsed);

        const hours = Math.floor(timeLeft / 3600);
        const minutes = Math.floor((timeLeft % 3600) / 60);
        const seconds = timeLeft % 60;

        timerElement.textContent =
            String(hours).padStart(2, '0') + ':' +
            String(minutes).padStart(2, '0') + ':' +
            String(seconds).padStart(2, '0');

        // Change color when time is running out
        if (timeLeft <= 300) { // Less than 5 minutes
            timerElement.classList.add('text-warning');
        }
        if (timeLeft <= 60) { // Less than 1 minute
            timerElement.classList.remove('text-warning');
            timerElement.classList.add('text-danger');
        }

        if (timeLeft <= 0) {
            clearInterval(timerInterval);
            timerInterval = null;

            // Prevent multiple submissions
            if (isSubmitting) return;
            isSubmitting = true;

            // Stop auto-save immediately
            stopAutoSave();

            // Auto-submit quiz
            const quizForm = document.getElementById('quizForm');
            if (quizForm) {
                Swal.fire({
                    title: 'Waktu Habis!',
                    text: 'Waktu pengerjaan kuis telah habis. Jawaban akan dikirim otomatis.',
                    icon: 'warning',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    showConfirmButton: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                // Fallback: Submit via AJAX if no button found
                const quizId = getQuizId();
                const attemptId = getAttemptId();
                const formData = new FormData(quizForm);

                fetch(`/student/quiz/${quizId}/submit/${attemptId}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    // quizForm.submit();
                    Swal.fire({
                        title: 'Berhasil!',
                        text: 'Jawaban telah berhasil dikirim.',
                        icon: 'success',
                        allowOutsideClick: false,
                        confirmButtonText: 'Lihat Hasil'
                    }).then(() => {
                        if (data.redirect) {
                            window.location.href = data.redirect;
                        } else {
                            window.location.href = `/student/quiz/result/${attemptId}`;
                        }
                    });
                })
                .catch(error => {
                    console.error('Submit error:', error);
                    Swal.fire({
                        title: 'Gagal Mengirim',
                        text: 'Terjadi kesalahan saat mengirim jawaban otomatis. Apakah Anda ingin mencoba mengirim secara manual?',
                        icon: 'error',
                        showCancelButton: true,
                        confirmButtonText: 'Kirim Manual',
                        cancelButtonText: 'Batal',
                        allowOutsideClick: false
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // Try manual submit via button click
                            const submitBtn = quizForm.querySelector('button[type="submit"]');
                            if (submitBtn) {
                                isSubmitting = false; // Reset flag to allow manual submit
                                submitBtn.click();
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'Tombol submit tidak ditemukan. Silakan refresh halaman.'
                                });
                            }
                        } else {
                            isSubmitting = false; // Reset flag
                        }
                    });
                });
            }
            return;
        }
    }

    // Update immediately
    updateTimer();

    // Update every second
    timerInterval = setInterval(updateTimer, 1000);
    timerStarted = true;
}

function stopTimer() {
    if (timerInterval) {
        clearInterval(timerInterval);
        timerInterval = null;
        timerStarted = false;
    }
}

// Initialize quiz functionality
function initTakeQuiz() {
    // Check if quiz form exists
    const quizForm = document.getElementById('quizForm');
    if (!quizForm) return;

    // Bind change events to all form inputs
    bindAnswerEvents();

    // Load any previously saved answers
    loadSavedAnswers();

    // Start auto-save interval
    startAutoSave();

    // Initialize timer (only if timer element exists)
    const timerElement = document.getElementById('timer');
    if (timerElement) {
        initTimer();
    }
}

// Bind change events to form inputs
function bindAnswerEvents() {
    // Radio buttons (single choice)
    document.querySelectorAll('input[type="radio"]').forEach(radio => {
        if (!radio.hasAttribute('data-event-bound')) {
            radio.setAttribute('data-event-bound', 'true');
            radio.addEventListener('change', function() {
                if (this.checked) {
                    saveAnswer(this);
                }
            });
        }
    });

    // Checkboxes (multiple choice)
    document.querySelectorAll('input[type="checkbox"]').forEach(checkbox => {
        if (!checkbox.hasAttribute('data-event-bound')) {
            checkbox.setAttribute('data-event-bound', 'true');
            checkbox.addEventListener('change', function() {
                saveAnswer(this);
            });
        }
    });

    // Text areas (essay questions)
    document.querySelectorAll('textarea').forEach(textarea => {
        if (!textarea.hasAttribute('data-event-bound')) {
            textarea.setAttribute('data-event-bound', 'true');
            textarea.addEventListener('input', function() {
                saveAnswer(this);
            });
        }
    });

    // File inputs (image uploads)
    document.querySelectorAll('input[type="file"]').forEach(fileInput => {
        if (!fileInput.hasAttribute('data-event-bound')) {
            fileInput.setAttribute('data-event-bound', 'true');
            fileInput.addEventListener('change', function() {
                saveAnswer(this);
            });
        }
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
let answersLoaded = false;

function loadSavedAnswers() {
    const quizId = getQuizId();
    const attemptId = getAttemptId();

    if (!quizId || !attemptId) {
        return;
    }

    // Prevent multiple loads
    if (answersLoaded) {
        return;
    }
    answersLoaded = true;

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
    // Clear existing interval first
    if (autoSaveInterval) {
        clearInterval(autoSaveInterval);
    }
    // Auto-save every 30 seconds as backup
    autoSaveInterval = setInterval(function() {
        if (!isSubmitting) {
            saveAllAnswers();
        }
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
function initializeQuizModule() {
    // Stop existing timer if any
    if (timerInterval) {
        stopTimer();
    }

    // Initialize quiz functionality
    initTakeQuiz();
}

document.addEventListener('DOMContentLoaded', function() {
    initializeQuizModule();
});

// Also try immediate initialization in case DOM is already loaded
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializeQuizModule);
} else {
    initializeQuizModule();
}

// Reinitialize after AJAX content load (for SPA navigation)
// Listen for content updates in v-render container
let contentObserver = null;

function setupContentObserver() {
    const vRender = document.querySelector('v-render');
    if (vRender && !contentObserver) {
        contentObserver = new MutationObserver(function(mutations) {
            // Check if timer element exists in the new content
            const timerElement = document.getElementById('timer');
            if (timerElement) {
                // Small delay to ensure DOM is fully ready
                setTimeout(function() {
                    initializeQuizModule();
                }, 100);
            }
        });

        contentObserver.observe(vRender, {
            childList: true,
            subtree: true
        });
    }
}

// Setup observer when DOM is ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', setupContentObserver);
} else {
    setupContentObserver();
}

// Also listen for custom event that might be triggered after AJAX load
document.addEventListener('quizContentLoaded', function() {
    initializeQuizModule();
});

// Clean up on page unload
window.addEventListener('beforeunload', function() {
    stopAutoSave();
    stopTimer();
});

// Export functions for external access
window.takeQuizModule = {
    stopAutoSave: stopAutoSave,
    stopTimer: stopTimer,
    initTimer: initTimer
};

} // End of module wrapper
