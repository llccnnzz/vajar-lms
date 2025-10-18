// Ujian Question Management Module
if (typeof optionCount === 'undefined') {
    let optionCount = 0;
}

optionCount = 0;

// Function to add default options
function addDefaultOptions() {
    if (document.getElementById('question_type').value === 'true_false') {
        addOption('True', false);
        addOption('False', false);
    } else {
        addOption('', false);
        addOption('', false);
    }
}

// Function to add option
function addOption(text = '', isCorrect = false) {
    optionCount++;
    const optionsList = document.getElementById('optionsList');

    if (!optionsList) {
        return;
    }

    // Set first option as correct by default
    const isFirstOption = optionsList.children.length === 0;
    const shouldBeCorrect = isFirstOption || isCorrect;

    const optionDiv = document.createElement('div');
    optionDiv.className = 'option-item';
    optionDiv.innerHTML = `
        <div class="row">
            <div class="col-md-8">
                <input type="text" class="form-control mb-2" name="options[${optionCount}][text]" placeholder="Masukkan teks opsi" value="${text}">
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="correct_option" value="${optionCount}" ${shouldBeCorrect ? 'checked' : ''}>
                    <label class="form-check-label">Benar</label>
                </div>
            </div>
            <div class="col-md-3">
                <input type="file" class="form-control" name="options[${optionCount}][image]" accept="image/*">
            </div>
            <div class="col-md-1 text-end">
                <button type="button" class="btn btn-sm btn-danger remove-option" title="Hapus Opsi">
                    <i class="bx bx-trash"></i>
                </button>
            </div>
        </div>
    `;

    optionsList.appendChild(optionDiv);

    // Add hidden input for is_correct
    const textInput = optionDiv.querySelector(`input[name="options[${optionCount}][text]"]`);
    if (textInput) {
        const hiddenInput = document.createElement('input');
        hiddenInput.type = 'hidden';
        hiddenInput.name = `options[${optionCount}][is_correct]`;
        hiddenInput.value = shouldBeCorrect ? '1' : '0';
        textInput.parentNode.appendChild(hiddenInput);
    }

    // Add remove functionality
    const removeBtn = optionDiv.querySelector('.remove-option');
    if (removeBtn) {
        removeBtn.addEventListener('click', function() {
            optionDiv.remove();
        });
    }
}

// Function to initialize ujian form
function initializeQuizForm() {
    const questionTypeSelect = document.getElementById('question_type');
    const optionsContainer = document.getElementById('optionsContainer');
    const optionsList = document.getElementById('optionsList');
    const addOptionBtn = document.getElementById('addOption');
    const addQuestionForm = document.getElementById('addQuestionForm');

    if (!questionTypeSelect || !optionsContainer || !optionsList) {
        return;
    }

    // Question type change handler
    questionTypeSelect.addEventListener('change', function() {
        if (this.value === 'multiple_choice') {
            optionsContainer.style.display = 'block';
            if (optionsList.children.length === 0) {
                addDefaultOptions();
            }
        } else {
            optionsContainer.style.display = 'none';
        }
    });

    // Add option button handler
    if (addOptionBtn) {
        addOptionBtn.addEventListener('click', function() {
            addOption();
        });
    }

    // Form validation
    if (addQuestionForm) {
        addQuestionForm.addEventListener('submit', function(e) {
            const questionType = questionTypeSelect.value;

            if (questionType === 'multiple_choice') {
                const options = document.querySelectorAll('input[name^="options["][name$="[text]"]');
                const correctOptions = document.querySelectorAll('input[name="correct_option"]:checked');

                if (options.length < 2) {
                    e.preventDefault();
                    alert('Minimal 2 opsi jawaban diperlukan');
                    return;
                }

                if (correctOptions.length === 0) {
                    e.preventDefault();
                    alert('Pilih jawaban yang benar');
                    return;
                }

                // Set correct option values
                options.forEach((input, index) => {
                    const optionNumber = input.name.match(/\[(\d+)\]/)[1];
                    const correctRadio = document.querySelector(`input[name="correct_option"][value="${optionNumber}"]`);
                    const isCorrect = correctRadio ? correctRadio.checked : false;

                    // Remove existing hidden input if any
                    const existingHidden = document.querySelector(`input[name="options[${optionNumber}][is_correct]"]`);
                    if (existingHidden) {
                        existingHidden.remove();
                    }

                    const hiddenInput = document.createElement('input');
                    hiddenInput.type = 'hidden';
                    hiddenInput.name = `options[${optionNumber}][is_correct]`;
                    hiddenInput.value = isCorrect ? '1' : '0';
                    input.parentNode.appendChild(hiddenInput);
                });
            }
        });
    }
}

initializeQuizForm();

// Edit question functionality
$(document).on('click', '.edit-question', function() {
    const questionId = $(this).data('id');

    // Show edit modal
    $('#editQuestionModal').modal('show');

    // Load question data via AJAX
    loadQuestionData(questionId);
});

// Function to load question data for editing
function loadQuestionData(questionId) {
    const courseId = window.courseId || window.location.pathname.match(/\/classroom\/([^\/]+)/)[1];
    const quizId = window.quizId || window.location.pathname.match(/\/quizzes\/([^\/]+)/)[1];

    $.ajax({
        url: `/teacher/classroom/${courseId}/quizzes/${quizId}/questions/${questionId}/data`,
        type: 'GET',
        success: function(response) {
            // Populate form fields
            $('#edit_question_type').val(response.question_type);
            $('#edit_question_text').val(response.question_text);
            $('#edit_points').val(response.points);
            $('#edit_is_active').prop('checked', response.is_active);

            // Set form action
            $('#editQuestionForm').attr('action', `/teacher/classroom/${courseId}/quizzes/${quizId}/questions/${questionId}`);

            // Handle image
            if (response.question_image) {
                $('#edit_image_preview').attr('src', `/storages/quiz-questions/${response.question_image}`);
                $('#edit_current_image').show();
            } else {
                $('#edit_current_image').hide();
            }

            // Handle options
            if (response.question_type === 'multiple_choice') {
                $('#edit_optionsContainer').show();
                $('#edit_optionsList').empty();

                if (response.options && response.options.length > 0) {
                    response.options.forEach(function(option) {
                        addEditOption(option.text, option.is_correct);
                    });
                } else {
                    addEditOption('', false);
                    addEditOption('', false);
                }
            } else {
                $('#edit_optionsContainer').hide();
            }

            // Initialize edit form
            initializeEditForm();
        },
        error: function(xhr) {
            console.error('Error loading question data:', xhr);
            alert('Gagal memuat data pertanyaan');
        }
    });
}

// Function to add option for edit modal
function addEditOption(text = '', isCorrect = false) {
    optionCount++;
    const optionsList = document.getElementById('edit_optionsList');

    if (!optionsList) {
        return;
    }

    // Set first option as correct by default (only if no existing options)
    const isFirstOption = optionsList.children.length === 0;
    const shouldBeCorrect = isFirstOption || isCorrect;

    const optionDiv = document.createElement('div');
    optionDiv.className = 'option-item';
    optionDiv.innerHTML = `
        <div class="row">
            <div class="col-md-8">
                <input type="text" class="form-control mb-2" name="options[${optionCount}][text]" placeholder="Masukkan teks opsi" value="${text}">
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="correct_option" value="${optionCount}" ${shouldBeCorrect ? 'checked' : ''}>
                    <label class="form-check-label">Benar</label>
                </div>
            </div>
            <div class="col-md-3">
                <input type="file" class="form-control" name="options[${optionCount}][image]" accept="image/*">
            </div>
            <div class="col-md-1 text-end">
                <button type="button" class="btn btn-sm btn-danger remove-option" title="Hapus Opsi">
                    <i class="bx bx-trash"></i>
                </button>
            </div>
        </div>
    `;

    optionsList.appendChild(optionDiv);

    // Add hidden input for is_correct
    const textInput = optionDiv.querySelector(`input[name="options[${optionCount}][text]"]`);
    if (textInput) {
        const hiddenInput = document.createElement('input');
        hiddenInput.type = 'hidden';
        hiddenInput.name = `options[${optionCount}][is_correct]`;
        hiddenInput.value = shouldBeCorrect ? '1' : '0';
        textInput.parentNode.appendChild(hiddenInput);
    }

    // Add remove functionality
    const removeBtn = optionDiv.querySelector('.remove-option');
    if (removeBtn) {
        removeBtn.addEventListener('click', function() {
            optionDiv.remove();
        });
    }
}

// Function to initialize edit form
function initializeEditForm() {
    const questionTypeSelect = document.getElementById('edit_question_type');
    const optionsContainer = document.getElementById('edit_optionsContainer');
    const addOptionBtn = document.getElementById('edit_addOption');

    if (!questionTypeSelect || !optionsContainer) {
        return;
    }

    // Question type change handler
    questionTypeSelect.addEventListener('change', function() {
        if (this.value === 'multiple_choice') {
            optionsContainer.style.display = 'block';
            if (document.getElementById('edit_optionsList').children.length === 0) {
                addEditOption('', false);
                addEditOption('', false);
            }
        } else {
            optionsContainer.style.display = 'none';
        }
    });

    // Add option button handler
    if (addOptionBtn) {
        addOptionBtn.addEventListener('click', function() {
            addEditOption();
        });
    }
}

// Edit form validation - separate function to avoid multiple event listeners
$(document).on('submit', '#editQuestionForm', function(e) {
    const questionType = $('#edit_question_type').val();

    if (questionType === 'multiple_choice') {
        const options = document.querySelectorAll('#edit_optionsList input[name^="options["][name$="[text]"]');
        const correctOptions = document.querySelectorAll('#edit_optionsList input[name="correct_option"]:checked');


        if (options.length < 2) {
            e.preventDefault();
            alert('Minimal 2 opsi jawaban diperlukan');
            return;
        }

        if (correctOptions.length === 0) {
            e.preventDefault();
            alert('Pilih jawaban yang benar');
            return;
        }

        // Set correct option values
        options.forEach((input, index) => {
            const optionNumber = input.name.match(/\[(\d+)\]/)[1];
            const correctRadio = document.querySelector(`#edit_optionsList input[name="correct_option"][value="${optionNumber}"]`);
            const isCorrect = correctRadio ? correctRadio.checked : false;


            // Remove existing hidden input if any
            const existingHidden = document.querySelector(`#edit_optionsList input[name="options[${optionNumber}][is_correct]"]`);
            if (existingHidden) {
                existingHidden.remove();
            }

            const hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = `options[${optionNumber}][is_correct]`;
            hiddenInput.value = isCorrect ? '1' : '0';
            input.parentNode.appendChild(hiddenInput);

        });

    }
});

// Delete question functionality - handled by mod_main.js
// No custom event handlers needed - use data-toggle="delete" attribute
