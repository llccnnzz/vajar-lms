// Quiz Question Management Module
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

    // Check question type to determine radio or checkbox
    const questionType = document.getElementById('question_type').value;
    const isMultipleSelect = questionType === 'multiple_select';
    const inputType = isMultipleSelect ? 'checkbox' : 'radio';
    const inputName = isMultipleSelect ? `options[${optionCount}][is_correct]` : 'correct_option';
    const inputValue = isMultipleSelect ? '1' : optionCount;

    const optionDiv = document.createElement('div');
    optionDiv.className = 'option-item';

    // For multiple_select, add hidden input before checkbox to ensure unchecked sends "0"
    const hiddenInputHtml = isMultipleSelect ? `<input type="hidden" name="${inputName}" value="0">` : '';

    optionDiv.innerHTML = `
        <div class="row">
            <div class="col-md-8">
                <input type="text" class="form-control mb-2" name="options[${optionCount}][text]" placeholder="Masukkan teks opsi" value="${text}">
                <div class="form-check">
                    ${hiddenInputHtml}
                    <input class="form-check-input" type="${inputType}" name="${inputName}" value="${inputValue}" ${shouldBeCorrect ? 'checked' : ''}>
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

    // Add hidden input for is_correct (only for radio/multiple_choice)
    if (!isMultipleSelect) {
        const textInput = optionDiv.querySelector(`input[name="options[${optionCount}][text]"]`);
        if (textInput) {
            const hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = `options[${optionCount}][is_correct]`;
            hiddenInput.value = shouldBeCorrect ? '1' : '0';
            textInput.parentNode.appendChild(hiddenInput);
        }
    }

    // Add remove functionality
    const removeBtn = optionDiv.querySelector('.remove-option');
    if (removeBtn) {
        removeBtn.addEventListener('click', function() {
            optionDiv.remove();
        });
    }
}

// Function to initialize quiz form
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
        if (this.value === 'multiple_choice' || this.value === 'multiple_select') {
            optionsContainer.style.display = 'block';

            // If options already exist, rebuild them with correct input type
            if (optionsList.children.length > 0) {
                const existingOptions = [];
                const optionInputs = optionsList.querySelectorAll('input[name^="options["][name$="[text]"]');

                // Save existing option values
                optionInputs.forEach((input, index) => {
                    const optionNumber = input.name.match(/\[(\d+)\]/)[1];
                    const correctInput = optionsList.querySelector(`input[value="${optionNumber}"][type="radio"], input[name="options[${optionNumber}][is_correct]"]`);
                    existingOptions.push({
                        text: input.value,
                        isCorrect: correctInput ? correctInput.checked : false
                    });
                });

                // Clear and rebuild options
                optionsList.innerHTML = '';
                optionCount = 0;
                existingOptions.forEach(option => {
                    addOption(option.text, option.isCorrect);
                });
            } else {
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

    // Form validation - use data attribute to prevent multiple attachments
    if (addQuestionForm && !addQuestionForm.hasAttribute('data-validator-attached')) {
        addQuestionForm.setAttribute('data-validator-attached', 'true');
        addQuestionForm.addEventListener('submit', function(e) {
            const questionType = questionTypeSelect.value;

            if (questionType === 'multiple_choice' || questionType === 'multiple_select') {
                const options = document.querySelectorAll('input[name^="options["][name$="[text]"]');
                const optionImages = document.querySelectorAll('input[name^="options["][name$="[image]"]');

                // Count valid options (either has text or image)
                let validOptionsCount = 0;
                options.forEach((textInput, index) => {
                    const imageInput = optionImages[index];
                    if (textInput.value.trim() !== '' || (imageInput && imageInput.files.length > 0)) {
                        validOptionsCount++;
                    }
                });

                if (validOptionsCount < 2) {
                    e.preventDefault();
                    e.stopImmediatePropagation();
                    Swal.fire({
                        icon: 'warning',
                        title: 'Perhatian',
                        text: 'Minimal 2 opsi jawaban diperlukan (teks atau gambar)'
                    });
                    return false;
                }

                // Different validation for multiple_choice vs multiple_select
                if (questionType === 'multiple_choice') {
                    const correctOptions = document.querySelectorAll('input[name="correct_option"]:checked');

                    if (correctOptions.length === 0) {
                        e.preventDefault();
                        e.stopImmediatePropagation();
                        Swal.fire({
                            icon: 'warning',
                            title: 'Perhatian',
                            text: 'Pilih jawaban yang benar'
                        });
                        return false;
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
                } else if (questionType === 'multiple_select') {
                    const correctOptions = document.querySelectorAll('input[name^="options["][name$="[is_correct]"]:checked');

                    if (correctOptions.length === 0) {
                        e.preventDefault();
                        e.stopImmediatePropagation();
                        Swal.fire({
                            icon: 'warning',
                            title: 'Perhatian',
                            text: 'Pilih minimal satu jawaban yang benar'
                        });
                        return false;
                    }
                }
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
            if (response.question_type === 'multiple_choice' || response.question_type === 'multiple_select') {
                $('#edit_optionsContainer').show();
                $('#edit_optionsList').empty();

                // Reset option count for edit form
                optionCount = 0;

                if (response.options && response.options.length > 0) {
                    response.options.forEach(function(option) {
                        // Handle null or undefined text values
                        const optionText = option.text === null || option.text === undefined ? '' : option.text;
                        addEditOption(optionText, option.is_correct, option.image);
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
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Gagal memuat data pertanyaan'
            });
        }
    });
}

// Function to add option for edit modal
function addEditOption(text = '', isCorrect = false, existingImage = null) {
    optionCount++;
    const optionsList = document.getElementById('edit_optionsList');

    if (!optionsList) {
        return;
    }

    // Use the actual isCorrect value from database, don't force first option as correct
    const shouldBeCorrect = isCorrect;

    // Check question type to determine radio or checkbox
    const questionType = document.getElementById('edit_question_type').value;
    const isMultipleSelect = questionType === 'multiple_select';
    const inputType = isMultipleSelect ? 'checkbox' : 'radio';
    const inputName = isMultipleSelect ? `options[${optionCount}][is_correct]` : 'correct_option';
    const inputValue = isMultipleSelect ? '1' : optionCount;

    const optionDiv = document.createElement('div');
    optionDiv.className = 'option-item';

    // For multiple_select, don't add hidden input - let checkbox handle the value
    // For multiple_choice, add hidden input to ensure unchecked sends "0"
    const hiddenInputHtml = isMultipleSelect ? '' : '';

    // Create image preview HTML if existing image exists
    const imagePreviewHtml = existingImage ?
        `<div class="mt-2">
            <img src="/storages/quiz-options/${existingImage}" alt="Current Image" class="img-fluid" style="max-height: 60px;">
            <p class="text-muted small mt-1">Gambar saat ini</p>
        </div>` : '';

    optionDiv.innerHTML = `
        <div class="row">
            <div class="col-md-8">
                <input type="text" class="form-control mb-2" name="options[${optionCount}][text]" placeholder="Masukkan teks opsi" value="${text}">
                <div class="form-check">
                    ${hiddenInputHtml}
                    <input class="form-check-input" type="${inputType}" name="${inputName}" value="${inputValue}" ${shouldBeCorrect ? 'checked' : ''}>
                    <label class="form-check-label">Benar</label>
                </div>
            </div>
            <div class="col-md-3">
                <input type="file" class="form-control" name="options[${optionCount}][image]" accept="image/*">
                ${imagePreviewHtml}
            </div>
            <div class="col-md-1 text-end">
                <button type="button" class="btn btn-sm btn-danger remove-option" title="Hapus Opsi">
                    <i class="bx bx-trash"></i>
                </button>
            </div>
        </div>
    `;

    optionsList.appendChild(optionDiv);

    // Add hidden input for is_correct (only for radio/multiple_choice)
    if (!isMultipleSelect) {
        const textInput = optionDiv.querySelector(`input[name="options[${optionCount}][text]"]`);
        if (textInput) {
            const hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = `options[${optionCount}][is_correct]`;
            hiddenInput.value = shouldBeCorrect ? '1' : '0';
            textInput.parentNode.appendChild(hiddenInput);
        }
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
        if (this.value === 'multiple_choice' || this.value === 'multiple_select') {
            optionsContainer.style.display = 'block';

            // If options already exist, rebuild them with correct input type
            const editOptionsList = document.getElementById('edit_optionsList');
            if (editOptionsList.children.length > 0) {
                const existingOptions = [];
                const optionInputs = editOptionsList.querySelectorAll('input[name^="options["][name$="[text]"]');

                // Save existing option values
                optionInputs.forEach((input, index) => {
                    const optionNumber = input.name.match(/\[(\d+)\]/)[1];
                    const correctInput = editOptionsList.querySelector(`input[value="${optionNumber}"][type="radio"], input[name="options[${optionNumber}][is_correct]"]`);
                    existingOptions.push({
                        text: input.value,
                        isCorrect: correctInput ? correctInput.checked : false
                    });
                });

                // Clear and rebuild options
                editOptionsList.innerHTML = '';
                optionCount = 0;
                existingOptions.forEach(option => {
                    addEditOption(option.text, option.isCorrect);
                });
            } else {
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

    if (questionType === 'multiple_choice' || questionType === 'multiple_select') {
        const options = document.querySelectorAll('#edit_optionsList input[name^="options["][name$="[text]"]');
        const optionImages = document.querySelectorAll('#edit_optionsList input[name^="options["][name$="[image]"]');

        // Count valid options (either has text or image or existing image)
        let validOptionsCount = 0;
        options.forEach((textInput, index) => {
            const imageInput = optionImages[index];
            const hasText = textInput.value.trim() !== '';
            const hasNewImage = imageInput && imageInput.files.length > 0;
            const hasExistingImage = imageInput && imageInput.closest('.col-md-3').querySelector('img');

            if (hasText || hasNewImage || hasExistingImage) {
                validOptionsCount++;
            }
        });

        if (validOptionsCount < 2) {
            e.preventDefault();
            e.stopImmediatePropagation();
            Swal.fire({
                icon: 'warning',
                title: 'Perhatian',
                text: 'Minimal 2 opsi jawaban diperlukan (teks atau gambar)'
            });
            return false;
        }

        // Different validation for multiple_choice vs multiple_select
        if (questionType === 'multiple_choice') {
            const correctOptions = document.querySelectorAll('#edit_optionsList input[name="correct_option"]:checked');

            if (correctOptions.length === 0) {
                e.preventDefault();
                e.stopImmediatePropagation();
                Swal.fire({
                    icon: 'warning',
                    title: 'Perhatian',
                    text: 'Pilih jawaban yang benar'
                });
                return false;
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
        } else if (questionType === 'multiple_select') {
            const correctOptions = document.querySelectorAll('#edit_optionsList input[name^="options["][name$="[is_correct]"]:checked');

            if (correctOptions.length === 0) {
                e.preventDefault();
                e.stopImmediatePropagation();
                Swal.fire({
                    icon: 'warning',
                    title: 'Perhatian',
                    text: 'Pilih minimal satu jawaban yang benar'
                });
                return false;
            }
        }
    }
});

// Delete question functionality - handled by mod_main.js
// No custom event handlers needed - use data-toggle="delete" attribute

// DataTable for quiz attempts (if dataTable exists)
if (typeof table == "undefined") {
    let table = null;
}

// Initialize DataTable for quiz attempts if element exists
if ($('#dataTable').length > 0) {
    // Get course ID from meta tag
    var courseId = $('meta[name="course-id"]').attr('content');

    // Initialize DataTable for quiz attempts
    table = initDataTable('#dataTable', [
        {
            name: 'student_name',
            data: 'student_name',
        },
        {
            name: 'status_badge',
            data: 'status_badge',
        },
        {
            name: 'score_display',
            data: 'score_display',
        },
        {
            name: 'percentage_display',
            data: 'percentage_display',
        },
        {
            name: 'started_at_formatted',
            data: 'started_at_formatted',
        },
        {
            name: 'submitted_at_formatted',
            data: 'submitted_at_formatted',
        },
        {
            name: 'actions',
            data: 'actions',
            sortable: false,
            searchable: false,
        }
    ], function () {
        // NO CUSTOM EVENT HANDLERS NEEDED
        // AJAX navigation is handled by mod_main.js
    });
}
