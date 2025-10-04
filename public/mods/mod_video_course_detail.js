if (typeof isEditMode === "undefined") {
    let isEditMode = false;
}

if (typeof currentVideoId === "undefined") {
    let currentVideoId = null;
}

// Add Video Button
$('.add-video-btn').on('click', function() {
    isEditMode = false;
    currentVideoId = null;
    $('#videoModalLabel').text('Tambah Video Course');
    $('#videoForm')[0].reset();
    $('#videoForm').attr('action', $('#videoForm').data('store-url'));
});

// Edit Video Button
$(document).on('click', '.edit-video-btn', function() {
    isEditMode = true;
    currentVideoId = $(this).data('id');
    $('#videoModalLabel').text('Edit Video Course');

    // Construct the update URL dynamically
    const updateUrl = $('#videoForm').data('update-url').replace('VIDEO_ID_PLACEHOLDER', currentVideoId);
    $('#videoForm').attr('action', updateUrl);

    // Get the video card data
    const videoCard = $(`[data-video-id="${currentVideoId}"]`);
    const videoTitle = videoCard.find('h6').text().replace(/^\d+\.\s*/, ''); // Remove numbering
    const videoDescription = videoCard.find('p.text-muted').text() || '';

    // Get the embedded video code from the iframe
    const embeddedVideo = videoCard.find('iframe').prop('outerHTML') || '';

    // Pre-fill the form
    $('#videoTitle').val(videoTitle);
    $('#videoDescription').val(videoDescription);
    $('#embeddedVideo').val(embeddedVideo);
    $('#orderIndex').val(0); // Reset order index

    $('#videoModal').modal('show');
});

// Delete functionality is handled by mod_main.js with data-toggle="delete"

// Initialize teacher discussion functionality
function initTeacherDiscussions() {
    // Discussion button click handler - use event delegation
    $(document).on('click', '.discussion-video-btn', function(e) {
        e.preventDefault();
        const videoId = $(this).data('id');
        const videoTitle = $(this).data('title');
        openDiscussionModal(videoId, videoTitle);
    });

    // Modal discussion form submission
    const modalDiscussionForm = document.getElementById('modalDiscussionForm');
    if (modalDiscussionForm) {
        modalDiscussionForm.addEventListener('submit', function(e) {
            e.preventDefault();
            submitModalDiscussion();
        });
    }

    // Character counter for modal discussion textarea
    const modalDiscussionContent = document.getElementById('modalDiscussionContent');
    const modalCharCount = document.getElementById('modalCharCount');

    if (modalDiscussionContent && modalCharCount) {
        modalDiscussionContent.addEventListener('input', function() {
            modalCharCount.textContent = this.value.length;
        });
    }

    // Add event listener for delete and reply buttons in modal
    document.addEventListener('click', function(e) {
        if (e.target.closest('.delete-modal-discussion-btn')) {
            e.preventDefault();
            const discussionId = e.target.closest('.delete-modal-discussion-btn').dataset.discussionId;
            deleteModalDiscussion(discussionId);
        }

        if (e.target.closest('.reply-modal-btn')) {
            e.preventDefault();
            const discussionId = e.target.closest('.reply-modal-btn').dataset.discussionId;
            showModalReplyForm(discussionId);
        }
    });
}

function openDiscussionModal(videoId, videoTitle) {
    // Update modal title
    const modalLabel = document.getElementById('discussionModalLabel');
    if (modalLabel) {
        modalLabel.innerHTML = `
            <i class="fa fa-comments"></i> Diskusi Video: ${videoTitle}
            <span class="badge bg-primary ms-2" id="modalDiscussionCount">0</span>
        `;
    }

    // Set current video ID
    window.currentVideoId = videoId;

    // Clear form
    const modalContent = document.getElementById('modalDiscussionContent');
    const modalCharCount = document.getElementById('modalCharCount');
    if (modalContent && modalCharCount) {
        modalContent.value = '';
        modalCharCount.textContent = '0';
    }

    // Load discussions for this video
    loadModalDiscussions();

    // Show modal
    const modal = new bootstrap.Modal(document.getElementById('discussionModal'));
    modal.show();
}

function loadModalDiscussions() {
    const discussionsList = document.getElementById('modalDiscussionsList');
    const discussionsLoading = document.getElementById('modalDiscussionsLoading');

    if (!discussionsList || !window.currentVideoId) return;

    // Show loading
    if (discussionsLoading) {
        discussionsLoading.style.display = 'block';
    }

    const courseId = getTeacherCourseId();
    const teachingMaterialId = getTeacherTeachingMaterialId();

    if (!courseId || !teachingMaterialId) {
        console.error('Missing course or teaching material ID for modal discussions');
        return;
    }

    fetch(`/teacher/classroom/${courseId}/teaching-materials/${teachingMaterialId}/video-course-detail/${window.currentVideoId}/discussions`, {
        method: 'GET',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            renderModalDiscussions(data.discussions);
            updateModalDiscussionCount(data.discussions.length);
        }
    })
    .catch(error => {
        console.error('Error loading modal discussions:', error);
    })
    .finally(() => {
        if (discussionsLoading) {
            discussionsLoading.style.display = 'none';
        }
    });
}

function renderModalDiscussions(discussions) {
    const discussionsList = document.getElementById('modalDiscussionsList');
    if (!discussionsList) return;

    if (discussions.length === 0) {
        discussionsList.innerHTML = `
            <div class="discussion-empty">
                <i class="fa fa-comments"></i>
                <p>Belum ada diskusi untuk video ini</p>
                <p class="text-muted">Jadilah yang pertama memulai diskusi!</p>
            </div>
        `;
        return;
    }

    let html = '';
    discussions.forEach(discussion => {
        html += renderModalDiscussionItem(discussion);
    });

    discussionsList.innerHTML = html;
}

function renderModalDiscussionItem(discussion) {
    const isPinned = discussion.is_pinned ? 'pinned' : '';
    // Use user_role from backend
    const userRole = discussion.user_role || 'User';
    const userName = discussion.user?.userable?.name || discussion.user?.name || 'Unknown';
    const userInitial = userName.charAt(0).toUpperCase();
    const createdAt = new Date(discussion.created_at).toLocaleString('id-ID', {
        year: 'numeric',
        month: '2-digit',
        day: '2-digit',
        hour: '2-digit',
        minute: '2-digit'
    });
    const isEdited = discussion.is_edited ? ' (diedit)' : '';

    // Check if current user can delete this discussion
    const canDelete = checkCanDeleteModalDiscussion(discussion);
    const deleteButtonStyle = canDelete ? '' : 'style="display: none;"';

    let repliesHtml = '';
    if (discussion.replies && discussion.replies.length > 0) {
        repliesHtml = '<div class="discussion-replies">';
        discussion.replies.forEach(reply => {
            repliesHtml += renderModalReplyItem(reply);
        });
        repliesHtml += '</div>';
    }

    return `
        <div class="discussion-item ${isPinned}" data-discussion-id="${discussion.hashid}">
            <div class="discussion-header">
                <div class="discussion-user">
                    <div class="discussion-user-avatar">${userInitial}</div>
                    <div class="discussion-user-info">
                        <div class="discussion-user-name">${userName}</div>
                        <div class="discussion-user-role">${userRole}</div>
                    </div>
                </div>
            </div>
            <div class="discussion-content">${discussion.content}</div>
            <div class="discussion-meta">
                <span>${createdAt}${isEdited}</span>
                <div class="discussion-actions">
                    <button class="btn btn-sm btn-outline-primary reply-modal-btn" data-discussion-id="${discussion.hashid}">
                        <i class="fa fa-reply"></i> Balas
                    </button>
                    <button class="btn btn-sm btn-outline-danger delete-modal-discussion-btn" data-discussion-id="${discussion.hashid}" ${deleteButtonStyle}>
                        <i class="fa fa-trash"></i> Hapus
                    </button>
                </div>
            </div>
            ${repliesHtml}
        </div>
    `;
}

function renderTeacherReplyItem(reply) {
    const userRole = reply.user?.userable ?
        (reply.user.userable.constructor.name === 'Teacher' ? 'Guru' : 'Siswa') :
        'User';
    const userName = reply.user?.userable?.name || reply.user?.name || 'Unknown';
    const userInitial = userName.charAt(0).toUpperCase();
    const createdAt = new Date(reply.created_at).toLocaleString('id-ID');
    const isEdited = reply.is_edited ? ' (diedit)' : '';

    return `
        <div class="discussion-reply" data-reply-id="${reply.id}">
            <div class="discussion-user">
                <div class="discussion-user-avatar">${userInitial}</div>
                <div class="discussion-user-info">
                    <div class="discussion-user-name">${userName}</div>
                    <div class="discussion-user-role">${userRole}</div>
                </div>
            </div>
            <div class="discussion-content">${reply.content}</div>
            <div class="discussion-meta">
                <span>${createdAt}${isEdited}</span>
            </div>
        </div>
    `;
}

function submitModalDiscussion() {
    const discussionContent = document.getElementById('modalDiscussionContent');
    if (!discussionContent || !discussionContent.value.trim()) return;

    const courseId = getTeacherCourseId();
    const teachingMaterialId = getTeacherTeachingMaterialId();

    if (!courseId || !teachingMaterialId || !window.currentVideoId) {
        console.error('Missing IDs for modal discussion submission');
        return;
    }

    const submitBtn = document.getElementById('submitModalDiscussion');
    if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Mengirim...';
    }

    fetch(`/teacher/classroom/${courseId}/teaching-materials/${teachingMaterialId}/video-course-detail/${window.currentVideoId}/discussions`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            content: discussionContent.value.trim()
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            discussionContent.value = '';
            document.getElementById('modalCharCount').textContent = '0';
            loadModalDiscussions(); // Reload discussions
        } else {
            alert('Error: ' + (data.message || 'Gagal mengirim diskusi'));
        }
    })
    .catch(error => {
        console.error('Error submitting modal discussion:', error);
        alert('Error: Gagal mengirim diskusi');
    })
    .finally(() => {
        if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fa fa-paper-plane"></i> Kirim Diskusi';
        }
    });
}

function showTeacherReplyForm(discussionId) {
    // Check if reply form already exists
    const existingForm = document.querySelector(`[data-parent-teacher-discussion="${discussionId}"]`);
    if (existingForm) {
        existingForm.remove();
        return;
    }

    // Create reply form
    const replyForm = document.createElement('div');
    replyForm.className = 'reply-form';
    replyForm.setAttribute('data-parent-teacher-discussion', discussionId);
    replyForm.innerHTML = `
        <div class="mb-3">
            <textarea class="form-control teacher-reply-content" rows="3" placeholder="Tulis balasan Anda..." maxlength="1000"></textarea>
            <div class="form-text">
                <span class="teacher-reply-char-count">0</span>/1000 karakter
            </div>
        </div>
        <div class="text-end">
            <button type="button" class="btn btn-secondary btn-sm cancel-teacher-reply-btn">Batal</button>
            <button type="button" class="btn btn-primary btn-sm submit-teacher-reply-btn" data-parent-id="${discussionId}">
                <i class="fa fa-paper-plane"></i> Kirim Balasan
            </button>
        </div>
    `;

    // Find the discussion item and add the form to its replies section
    const discussionElement = document.querySelector(`[data-discussion-id="${discussionId}"]`);
    if (discussionElement) {
        let repliesSection = discussionElement.querySelector('.discussion-replies');
        if (!repliesSection) {
            repliesSection = document.createElement('div');
            repliesSection.className = 'discussion-replies';
            discussionElement.appendChild(repliesSection);
        }
        repliesSection.appendChild(replyForm);

        // Add character counter
        const replyContent = replyForm.querySelector('.teacher-reply-content');
        const charCount = replyForm.querySelector('.teacher-reply-char-count');

        replyContent.addEventListener('input', function() {
            charCount.textContent = this.value.length;
        });

        // Add event listeners for buttons
        replyForm.querySelector('.cancel-teacher-reply-btn').addEventListener('click', function() {
            replyForm.remove();
        });

        replyForm.querySelector('.submit-teacher-reply-btn').addEventListener('click', function() {
            submitTeacherReply(discussionId, replyContent.value.trim());
        });
    }
}

function submitTeacherReply(parentDiscussionId, content) {
    if (!content) {
        alert('Konten balasan tidak boleh kosong');
        return;
    }

    const courseId = getTeacherCourseId();
    const teachingMaterialId = getTeacherTeachingMaterialId();

    if (!courseId || !teachingMaterialId) {
        console.error('Missing IDs for teacher reply submission');
        return;
    }

    // Get the first video course detail ID for discussions
    const firstVideoElement = document.querySelector('[data-video-id]');
    if (!firstVideoElement) {
        console.error('No video course details found');
        return;
    }

    const videoCourseDetailId = firstVideoElement.dataset.videoId;

    const submitBtn = document.querySelector(`[data-parent-id="${parentDiscussionId}"]`);
    if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Mengirim...';
    }

    fetch(`/teacher/classroom/${courseId}/teaching-materials/${teachingMaterialId}/video-course-detail/${videoCourseDetailId}/discussions`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            content: content,
            parent_id: parentDiscussionId
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Remove the reply form
            const replyForm = document.querySelector(`[data-parent-teacher-discussion="${parentDiscussionId}"]`);
            if (replyForm) {
                replyForm.remove();
            }

            // Reload discussions to show the new reply
            loadTeacherDiscussions();
        } else {
            alert('Error: ' + (data.message || 'Gagal mengirim balasan'));
        }
    })
    .catch(error => {
        console.error('Error submitting teacher reply:', error);
        alert('Error: Gagal mengirim balasan');
    })
    .finally(() => {
        if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fa fa-paper-plane"></i> Kirim Balasan';
        }
    });
}

function deleteTeacherDiscussion(discussionId) {
    if (!confirm('Apakah Anda yakin ingin menghapus diskusi ini?')) {
        return;
    }

    const courseId = getTeacherCourseId();
    const teachingMaterialId = getTeacherTeachingMaterialId();

    if (!courseId || !teachingMaterialId) {
        console.error('Missing IDs for teacher discussion deletion');
        return;
    }

    // Get the first video course detail ID for discussions
    const firstVideoElement = document.querySelector('[data-video-id]');
    if (!firstVideoElement) {
        console.error('No video course details found');
        return;
    }

    const videoCourseDetailId = firstVideoElement.dataset.videoId;

    fetch(`/teacher/classroom/${courseId}/teaching-materials/${teachingMaterialId}/video-course-detail/${videoCourseDetailId}/discussions/${discussionId}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Remove the discussion from UI
            const discussionElement = document.querySelector(`[data-discussion-id="${discussionId}"]`);
            if (discussionElement) {
                discussionElement.remove();
            }

            // Update discussion count
            const discussionsList = document.getElementById('teacherDiscussionsList');
            const remainingDiscussions = discussionsList.querySelectorAll('.discussion-item').length;
            updateTeacherDiscussionCount(remainingDiscussions);

            // Show success message
            alert('Diskusi berhasil dihapus');
        } else {
            alert('Error: ' + (data.message || 'Gagal menghapus diskusi'));
        }
    })
    .catch(error => {
        console.error('Error deleting teacher discussion:', error);
        alert('Error: Gagal menghapus diskusi');
    });
}

function updateModalDiscussionCount(count) {
    const discussionCount = document.getElementById('modalDiscussionCount');
    if (discussionCount) {
        discussionCount.textContent = count;
    }
}

function checkCanDeleteModalDiscussion(discussion) {
    // Get current user ID and role from meta tags
    const currentUserId = document.querySelector('meta[name="user-id"]')?.getAttribute('content');
    const currentUserRole = document.querySelector('meta[name="user-role"]')?.getAttribute('content');

    if (!currentUserId) return false;

    // User can delete their own discussions
    if (discussion.user_id == currentUserId) {
        return true;
    }

    // Teachers can delete any discussion
    if (currentUserRole === 'Guru' || currentUserRole === 'Administrator') {
        return true;
    }

    return false;
}

function renderModalReplyItem(reply) {
    // Use user_role from backend
    const userRole = reply.user_role || 'User';
    const userName = reply.user?.userable?.name || reply.user?.name || 'Unknown';
    const userInitial = userName.charAt(0).toUpperCase();
    const createdAt = new Date(reply.created_at).toLocaleString('id-ID', {
        year: 'numeric',
        month: '2-digit',
        day: '2-digit',
        hour: '2-digit',
        minute: '2-digit'
    });
    const isEdited = reply.is_edited ? ' (diedit)' : '';

    // Check if current user can delete this reply
    const canDelete = checkCanDeleteModalDiscussion(reply);
    const deleteButtonStyle = canDelete ? '' : 'style="display: none;"';

    return `
        <div class="discussion-reply" data-discussion-id="${reply.hashid}">
            <div class="discussion-user">
                <div class="discussion-user-avatar">${userInitial}</div>
                <div class="discussion-user-info">
                    <div class="discussion-user-name">${userName}</div>
                    <div class="discussion-user-role">${userRole}</div>
                </div>
            </div>
            <div class="discussion-content">${reply.content}</div>
            <div class="discussion-meta">
                <span>${createdAt}${isEdited}</span>
                <div class="discussion-actions">
                    <button class="btn btn-sm btn-outline-danger delete-modal-discussion-btn" data-discussion-id="${reply.hashid}" ${deleteButtonStyle}>
                        <i class="fa fa-trash"></i> Hapus
                    </button>
                </div>
            </div>
        </div>
    `;
}

function showModalReplyForm(discussionId) {
    // Check if reply form already exists
    const existingForm = document.querySelector(`[data-parent-modal-discussion="${discussionId}"]`);
    if (existingForm) {
        existingForm.remove();
        return;
    }

    // Create reply form
    const replyForm = document.createElement('div');
    replyForm.className = 'reply-form';
    replyForm.setAttribute('data-parent-modal-discussion', discussionId);
    replyForm.innerHTML = `
        <div class="mb-3">
            <textarea class="form-control modal-reply-content" rows="3" placeholder="Tulis balasan Anda..." maxlength="1000"></textarea>
            <div class="form-text">
                <span class="modal-reply-char-count">0</span>/1000 karakter
            </div>
        </div>
        <div class="text-end">
            <button type="button" class="btn btn-secondary btn-sm cancel-modal-reply-btn">Batal</button>
            <button type="button" class="btn btn-primary btn-sm submit-modal-reply-btn" data-parent-id="${discussionId}">
                <i class="fa fa-paper-plane"></i> Kirim Balasan
            </button>
        </div>
    `;

    // Find the discussion item and add the form to its replies section
    const discussionElement = document.querySelector(`[data-discussion-id="${discussionId}"]`);
    if (discussionElement) {
        let repliesSection = discussionElement.querySelector('.discussion-replies');
        if (!repliesSection) {
            repliesSection = document.createElement('div');
            repliesSection.className = 'discussion-replies';
            discussionElement.appendChild(repliesSection);
        }
        repliesSection.appendChild(replyForm);

        // Add character counter
        const replyContent = replyForm.querySelector('.modal-reply-content');
        const charCount = replyForm.querySelector('.modal-reply-char-count');

        replyContent.addEventListener('input', function() {
            charCount.textContent = this.value.length;
        });

        // Add event listeners for buttons
        replyForm.querySelector('.cancel-modal-reply-btn').addEventListener('click', function() {
            replyForm.remove();
        });

        replyForm.querySelector('.submit-modal-reply-btn').addEventListener('click', function() {
            submitModalReply(discussionId, replyContent.value.trim());
        });
    }
}

function submitModalReply(parentDiscussionId, content) {
    if (!content) {
        alert('Konten balasan tidak boleh kosong');
        return;
    }

    const courseId = getTeacherCourseId();
    const teachingMaterialId = getTeacherTeachingMaterialId();

    if (!courseId || !teachingMaterialId || !window.currentVideoId) {
        console.error('Missing IDs for modal reply submission');
        return;
    }

    const submitBtn = document.querySelector(`[data-parent-id="${parentDiscussionId}"]`);
    if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Mengirim...';
    }

    fetch(`/teacher/classroom/${courseId}/teaching-materials/${teachingMaterialId}/video-course-detail/${window.currentVideoId}/discussions`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            content: content,
            parent_id: parentDiscussionId
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Remove the reply form
            const replyForm = document.querySelector(`[data-parent-modal-discussion="${parentDiscussionId}"]`);
            if (replyForm) {
                replyForm.remove();
            }

            // Reload discussions to show the new reply
            loadModalDiscussions();
        } else {
            alert('Error: ' + (data.message || 'Gagal mengirim balasan'));
        }
    })
    .catch(error => {
        console.error('Error submitting modal reply:', error);
        alert('Error: Gagal mengirim balasan');
    })
    .finally(() => {
        if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fa fa-paper-plane"></i> Kirim Balasan';
        }
    });
}

function deleteModalDiscussion(discussionId) {
    if (!confirm('Apakah Anda yakin ingin menghapus diskusi ini?')) {
        return;
    }

    const courseId = getTeacherCourseId();
    const teachingMaterialId = getTeacherTeachingMaterialId();

    if (!courseId || !teachingMaterialId || !window.currentVideoId) {
        console.error('Missing IDs for modal discussion deletion');
        return;
    }

    fetch(`/teacher/classroom/${courseId}/teaching-materials/${teachingMaterialId}/video-course-detail/${window.currentVideoId}/discussions/${discussionId}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Remove the discussion from UI
            const discussionElement = document.querySelector(`[data-discussion-id="${discussionId}"]`);
            if (discussionElement) {
                discussionElement.remove();
            }

            // Update discussion count
            const discussionsList = document.getElementById('modalDiscussionsList');
            const remainingDiscussions = discussionsList.querySelectorAll('.discussion-item').length;
            updateModalDiscussionCount(remainingDiscussions);

            // Show success message
            alert('Diskusi berhasil dihapus');
        } else {
            alert('Error: ' + (data.message || 'Gagal menghapus diskusi'));
        }
    })
    .catch(error => {
        console.error('Error deleting modal discussion:', error);
        alert('Error: Gagal menghapus diskusi');
    });
}

function getTeacherCourseId() {
    // Get course ID from HTML data attribute
    const container = document.querySelector('[data-course-id]');
    return container ? container.dataset.courseId : null;
}

function getTeacherTeachingMaterialId() {
    // Get teaching material ID from HTML data attribute
    const container = document.querySelector('[data-teaching-material-id]');
    return container ? container.dataset.teachingMaterialId : null;
}

// Initialize teacher discussions
initTeacherDiscussions();
