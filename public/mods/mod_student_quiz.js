// Student Ujian Module
document.addEventListener('DOMContentLoaded', function() {
    // Ujian timer functionality
    let timeLeft = 0;
    let timerInterval;

    function startTimer(seconds) {
        timeLeft = seconds;
        updateTimerDisplay();

        timerInterval = setInterval(function() {
            timeLeft--;
            updateTimerDisplay();

            if (timeLeft <= 0) {
                clearInterval(timerInterval);
                alert('Waktu ujian telah habis! Ujian akan otomatis disubmit.');
                document.getElementById('quizForm').submit();
            }
        }, 1000);
    }

    function updateTimerDisplay() {
        const hours = Math.floor(timeLeft / 3600);
        const minutes = Math.floor((timeLeft % 3600) / 60);
        const seconds = timeLeft % 60;

        const timerElement = document.getElementById('timer');
        if (timerElement) {
            timerElement.textContent =
                String(hours).padStart(2, '0') + ':' +
                String(minutes).padStart(2, '0') + ':' +
                String(seconds).padStart(2, '0');

            // Change color when time is running low
            if (timeLeft <= 300) { // 5 minutes
                timerElement.classList.add('text-danger');
            } else if (timeLeft <= 600) { // 10 minutes
                timerElement.classList.add('text-warning');
            }
        }
    }

    // Auto-save functionality
    let autoSaveInterval;

    function startAutoSave() {
        autoSaveInterval = setInterval(function() {
            saveAnswers();
        }, 30000); // Auto-save every 30 seconds
    }

    function stopAutoSave() {
        if (autoSaveInterval) {
            clearInterval(autoSaveInterval);
        }
    }

    function saveAnswers() {
        const formData = new FormData(document.getElementById('quizForm'));
        const answers = {};

        for (let [key, value] of formData.entries()) {
            if (key.startsWith('answers[')) {
                answers[key] = value;
            }
        }

        localStorage.setItem('quiz_answers_' + getAttemptId(), JSON.stringify(answers));
        console.log('Answers auto-saved');
    }

    function loadSavedAnswers() {
        const savedAnswers = localStorage.getItem('quiz_answers_' + getAttemptId());
        if (savedAnswers) {
            const answers = JSON.parse(savedAnswers);

            for (let [key, value] of Object.entries(answers)) {
                const input = document.querySelector(`[name="${key}"]`);
                if (input) {
                    if (input.type === 'radio') {
                        input.checked = input.value === value;
                    } else {
                        input.value = value;
                    }
                }
            }
        }
    }

    function getAttemptId() {
        // Extract attempt ID from URL or form
        const url = window.location.pathname;
        const matches = url.match(/\/take\/([^\/]+)/);
        return matches ? matches[1] : '';
    }

    // Progress tracking
    function updateProgress() {
        const totalQuestions = document.querySelectorAll('.question-item').length;
        const answeredQuestions = document.querySelectorAll('.question-item').length -
            document.querySelectorAll('.question-item:not(:has(input:checked, textarea:not(:placeholder-shown)))').length;

        const progress = Math.round((answeredQuestions / totalQuestions) * 100);

        // Update progress indicator if exists
        const progressElement = document.getElementById('progress');
        if (progressElement) {
            progressElement.style.width = progress + '%';
            progressElement.textContent = progress + '%';
        }
    }

    // Question navigation
    function addQuestionNavigation() {
        const questions = document.querySelectorAll('.question-item');

        questions.forEach((question, index) => {
            const questionNumber = index + 1;
            const navButton = document.createElement('button');
            navButton.className = 'btn btn-sm btn-outline-primary me-2 mb-2';
            navButton.textContent = questionNumber;
            navButton.onclick = function() {
                question.scrollIntoView({ behavior: 'smooth' });
            };

            // Add to navigation container if exists
            const navContainer = document.getElementById('questionNav');
            if (navContainer) {
                navContainer.appendChild(navButton);
            }
        });
    }

    // Form validation
    function validateForm() {
        const requiredFields = document.querySelectorAll('input[required], textarea[required]');
        let isValid = true;

        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                field.classList.add('is-invalid');
                isValid = false;
            } else {
                field.classList.remove('is-invalid');
            }
        });

        return isValid;
    }

    // Submit confirmation
    function setupSubmitConfirmation() {
        const submitBtn = document.getElementById('submitQuiz');
        const submitModal = document.getElementById('submitModal');
        const confirmSubmit = document.getElementById('confirmSubmit');

        if (submitBtn && submitModal) {
            submitBtn.addEventListener('click', function(e) {
                e.preventDefault();
                submitModal.modal('show');
            });

            if (confirmSubmit) {
                confirmSubmit.addEventListener('click', function() {
                    stopAutoSave();
                    localStorage.removeItem('quiz_answers_' + getAttemptId());
                    document.getElementById('quizForm').submit();
                });
            }
        }
    }

    // Preview answers functionality
    function setupPreviewAnswers() {
        const previewBtn = document.getElementById('previewAnswers');
        const previewModal = document.getElementById('previewModal');
        const previewContent = document.getElementById('previewContent');

        if (previewBtn && previewModal && previewContent) {
            previewBtn.addEventListener('click', function() {
                const formData = new FormData(document.getElementById('quizForm'));
                let previewHtml = '<h6>Jawaban Anda:</h6><ul class="list-group">';

                let questionIndex = 1;
                document.querySelectorAll('.question-item').forEach(function(questionItem) {
                    const questionText = questionItem.querySelector('p.h6').textContent;

                    previewHtml += `<li class="list-group-item">
                        <strong>Pertanyaan ${questionIndex}:</strong> ${questionText}<br>`;

                    // Check for selected options
                    const selectedOption = questionItem.querySelector('input[type="radio"]:checked');
                    if (selectedOption) {
                        const optionText = selectedOption.nextElementSibling.textContent.trim();
                        previewHtml += `<strong>Jawaban:</strong> ${optionText}`;
                    } else {
                        // Check for text answer
                        const textAnswer = questionItem.querySelector('textarea');
                        if (textAnswer && textAnswer.value.trim()) {
                            previewHtml += `<strong>Jawaban:</strong> ${textAnswer.value}`;
                        } else {
                            previewHtml += `<strong>Jawaban:</strong> <em class="text-muted">Belum dijawab</em>`;
                        }
                    }

                    previewHtml += '</li>';
                    questionIndex++;
                });

                previewHtml += '</ul>';
                previewContent.innerHTML = previewHtml;
                previewModal.modal('show');
            });
        }
    }

    // Save progress functionality
    function setupSaveProgress() {
        const saveBtn = document.getElementById('saveProgress');

        if (saveBtn) {
            saveBtn.addEventListener('click', function() {
                saveAnswers();
                showNotification('Progress tersimpan', 'success');
            });
        }
    }

    // Notification system
    function showNotification(message, type) {
        const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
        const notification = document.createElement('div');
        notification.className = `alert ${alertClass} alert-dismissible fade show position-fixed`;
        notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
        notification.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;

        document.body.appendChild(notification);

        setTimeout(function() {
            notification.remove();
        }, 3000);
    }

    // Initialize all functionality
    function initialize() {
        // Load saved answers
        loadSavedAnswers();

        // Start auto-save
        startAutoSave();

        // Setup event listeners
        setupSubmitConfirmation();
        setupPreviewAnswers();
        setupSaveProgress();

        // Add question navigation
        addQuestionNavigation();

        // Track progress on input changes
        document.addEventListener('input', updateProgress);
        document.addEventListener('change', updateProgress);

        // Initial progress update
        updateProgress();

        // Clean up on page unload
        window.addEventListener('beforeunload', function() {
            stopAutoSave();
        });
    }

    // Start initialization
    initialize();
});
