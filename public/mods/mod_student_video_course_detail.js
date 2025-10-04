/**
 * Student Video Course Detail Module
 * Handles video course viewing interface similar to Udemy
 */

// Prevent multiple initializations
if (typeof window.studentVideoCourseInitialized === 'undefined') {
    window.studentVideoCourseInitialized = true;

if (typeof currentVideoId === 'undefined') {
    var currentVideoId = null;
}
if (typeof videoStartTime === 'undefined') {
    var videoStartTime = null;
}
if (typeof progressInterval === 'undefined') {
    var progressInterval = null;
}

// Simple initialization without class
function initStudentVideoCourse() {
    console.log('Student video course module loaded');

    // Bind click events to video items
    document.addEventListener('click', function(e) {
        if (e.target.closest('.video-item')) {
            e.preventDefault();
            const videoItem = e.target.closest('.video-item');
            console.log('Video item clicked:', videoItem.dataset.title);
            playVideo(videoItem);
        }
    });

    // Start tracking for the first video if it exists
    const firstVideoItem = document.querySelector('.video-item.active');
    if (firstVideoItem) {
        startVideoTracking(firstVideoItem);
    }

    // Initialize discussion functionality
    initDiscussionForum();
}

function playVideo(videoItem) {
    console.log('Playing video:', videoItem.dataset.title);

    // Stop tracking current video
    stopVideoTracking();

    // Remove active class from all video items
    document.querySelectorAll('.video-item').forEach(item => {
        item.classList.remove('active');
    });

    // Add active class to clicked video
    videoItem.classList.add('active');

    // Update video player
    const embeddedVideo = videoItem.dataset.embeddedVideo;
    const title = videoItem.dataset.title;
    const description = videoItem.dataset.description;

    console.log('Embedded video content:', embeddedVideo);

    // Update video player content
    const videoPlayer = document.getElementById('videoPlayer');
    const videoWrapper = videoPlayer ? videoPlayer.querySelector('.video-content-wrapper') : null;

    if (videoPlayer && videoWrapper) {
        console.log('Video player found, updating content...');
        // Clear existing content first
        videoWrapper.innerHTML = '';

        // Add the new embedded video content directly
        videoWrapper.innerHTML = embeddedVideo;

        // Force re-render by temporarily hiding and showing
        videoPlayer.style.display = 'none';
        setTimeout(() => {
            videoPlayer.style.display = 'block';
            console.log('Video player updated');
        }, 10);
    } else {
        console.error('Video player or wrapper element not found!');
    }

    // Update video info
    const titleElement = document.getElementById('currentVideoTitle');
    const descriptionElement = document.getElementById('currentVideoDescription');

    if (titleElement) {
        titleElement.textContent = title;
    }

    if (descriptionElement) {
        if (description) {
            descriptionElement.textContent = description;
            descriptionElement.style.display = 'block';
        } else {
            descriptionElement.style.display = 'none';
        }
    }

    // Start tracking for the new video
    startVideoTracking(videoItem);

    // Load discussions for the new video
    loadDiscussions();
}

function startVideoTracking(videoItem) {
    currentVideoId = videoItem.dataset.videoId;
    videoStartTime = Date.now();

    console.log('Starting video tracking for:', currentVideoId);

    // Clear any existing interval
    if (progressInterval) {
        clearInterval(progressInterval);
    }

    // Track progress every 5 seconds for more accurate tracking
    progressInterval = setInterval(() => {
        trackVideoProgress(videoItem);
    }, 5000);

    // Also track when user leaves the page
    window.addEventListener('beforeunload', stopVideoTracking);
}

function stopVideoTracking() {
    if (currentVideoId && videoStartTime) {
        const timeSpent = Math.floor((Date.now() - videoStartTime) / 1000);
        console.log('Stopping video tracking. Time spent:', timeSpent, 'seconds');

        // Send final progress update
        trackVideoProgress(null, timeSpent);
    }

    if (progressInterval) {
        clearInterval(progressInterval);
        progressInterval = null;
    }

    currentVideoId = null;
    videoStartTime = null;
}

function trackVideoProgress(videoItem, timeSpent = null) {
    if (!currentVideoId) return;

    const actualTimeSpent = timeSpent || Math.floor((Date.now() - videoStartTime) / 1000);

    console.log('Tracking progress for video:', currentVideoId, 'Time spent:', actualTimeSpent);

    // Get the current video item if not provided
    if (!videoItem) {
        videoItem = document.querySelector(`[data-video-id="${currentVideoId}"]`);
    }

    if (!videoItem) return;

    // Get current time watched from data attribute
    const currentTimeWatched = parseInt(videoItem.dataset.timeWatched) || 0;
    const totalTimeWatched = currentTimeWatched + actualTimeSpent;

    // Update the data attribute
    videoItem.dataset.timeWatched = totalTimeWatched;

    // Get IDs for debugging
    const courseId = getCourseId();
    const teachingMaterialId = getTeachingMaterialId();

    console.log('Course ID:', courseId);
    console.log('Teaching Material ID:', teachingMaterialId);
    console.log('Video ID:', currentVideoId);

    if (!courseId || !teachingMaterialId) {
        console.error('Missing course or teaching material ID');
        return;
    }

    // Send progress to server
    fetch(`/student/${courseId}/teaching-materials/${teachingMaterialId}/video-course-detail/${currentVideoId}/track-progress`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            time_watched: totalTimeWatched,
            total_duration: null // We don't have total duration for embedded videos
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            console.log('Progress updated:', data);
            updateProgressUI(videoItem, data);

            // Show completion notification
            if (data.is_completed && !videoItem.classList.contains('completed')) {
                showNotification('Video berhasil diselesaikan!', 'success');
            }
        }
    })
    .catch(error => {
        console.error('Error tracking progress:', error);
        showNotification('Error tracking progress: ' + error.message, 'error');
    });
}

function updateProgressUI(videoItem, data) {
    // Update progress percentage
    if (data.progress_percentage) {
        videoItem.dataset.progress = data.progress_percentage;

        // Update progress bar if it exists
        const progressBar = videoItem.querySelector('.video-progress .progress-bar');
        if (progressBar) {
            progressBar.style.width = data.progress_percentage + '%';
        }
    }

    // Mark as completed if needed
    if (data.is_completed) {
        videoItem.classList.add('completed');

        // Add checkmark icon
        const titleElement = videoItem.querySelector('.video-title');
        if (titleElement && !titleElement.querySelector('.fa-check-circle')) {
            titleElement.innerHTML += ' <i class="fa fa-check-circle text-success ml-2"></i>';
        }
    }

    // Update overall progress
    if (data.overall_progress !== undefined) {
        const overallProgressElement = document.getElementById('overallProgress');
        const progressBarElement = document.getElementById('progressBar');

        if (overallProgressElement) {
            overallProgressElement.textContent = Math.round(data.overall_progress) + '%';
        }

        if (progressBarElement) {
            progressBarElement.style.width = data.overall_progress + '%';
        }
    }
}

function getCourseId() {
    // Get course ID from HTML data attribute
    const container = document.querySelector('[data-course-id]');
    return container ? container.dataset.courseId : null;
}

function getTeachingMaterialId() {
    // Get teaching material ID from HTML data attribute
    const container = document.querySelector('[data-teaching-material-id]');
    return container ? container.dataset.teachingMaterialId : null;
}

function showNotification(message, type) {
    const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
    const notification = `
        <div class="alert ${alertClass} alert-dismissible fade show" role="alert" style="position: fixed; top: 20px; right: 20px; z-index: 9999; min-width: 300px;">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    `;
    document.body.insertAdjacentHTML('beforeend', notification);

    // Auto remove after 5 seconds
    setTimeout(() => {
        const alert = document.querySelector('.alert');
        if (alert) {
            alert.remove();
        }
    }, 5000);
}

// Discussion Forum Functions
function initDiscussionForum() {
    // Character counter for discussion textarea
    const discussionContent = document.getElementById('discussionContent');
    const charCount = document.getElementById('charCount');

    if (discussionContent && charCount) {
        discussionContent.addEventListener('input', function() {
            charCount.textContent = this.value.length;
        });
    }

    // Discussion form submission
    const discussionForm = document.getElementById('discussionForm');
    if (discussionForm) {
        discussionForm.addEventListener('submit', function(e) {
            e.preventDefault();
            submitDiscussion();
        });
    }

    // Load initial discussions
    loadDiscussions();

    // Add event listener for delete and reply buttons
    document.addEventListener('click', function(e) {
        if (e.target.closest('.delete-discussion-btn')) {
            e.preventDefault();
            const discussionId = e.target.closest('.delete-discussion-btn').dataset.discussionId;
            deleteDiscussion(discussionId);
        }

        if (e.target.closest('.reply-btn')) {
            e.preventDefault();
            const discussionId = e.target.closest('.reply-btn').dataset.discussionId;
            showReplyForm(discussionId);
        }
    });
}

function loadDiscussions() {
    if (!currentVideoId) return;

    const discussionsList = document.getElementById('discussionsList');
    const discussionsLoading = document.getElementById('discussionsLoading');

    if (!discussionsList) return;

    // Show loading
    if (discussionsLoading) {
        discussionsLoading.style.display = 'block';
    }

    const courseId = getCourseId();
    const teachingMaterialId = getTeachingMaterialId();

    if (!courseId || !teachingMaterialId) {
        console.error('Missing course or teaching material ID for discussions');
        return;
    }

    fetch(`/student/${courseId}/teaching-materials/${teachingMaterialId}/video-course-detail/${currentVideoId}/discussions`, {
        method: 'GET',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            renderDiscussions(data.discussions);
            updateDiscussionCount(data.discussions.length);
        }
    })
    .catch(error => {
        console.error('Error loading discussions:', error);
    })
    .finally(() => {
        if (discussionsLoading) {
            discussionsLoading.style.display = 'none';
        }
    });
}

function renderDiscussions(discussions) {
    const discussionsList = document.getElementById('discussionsList');
    if (!discussionsList) return;

    if (discussions.length === 0) {
        discussionsList.innerHTML = `
            <div class="discussion-empty">
                <i class="fa fa-comments"></i>
                <p>Belum ada diskusi untuk video ini</p>
                <p class="text-muted">Jadilah yang pertama berkomentar!</p>
            </div>
        `;
        return;
    }

    let html = '';
    discussions.forEach(discussion => {
        html += renderDiscussionItem(discussion);
    });

    discussionsList.innerHTML = html;
}

function renderDiscussionItem(discussion) {
    const isPinned = discussion.is_pinned ? 'pinned' : '';
    const userRole = discussion.user?.userable ?
        (discussion.user.userable.constructor.name === 'Teacher' ? 'Guru' : 'Siswa') :
        'User';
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
    const canDelete = checkCanDeleteDiscussion(discussion);
    const deleteButtonStyle = canDelete ? '' : 'style="display: none;"';

    let repliesHtml = '';
    if (discussion.replies && discussion.replies.length > 0) {
        repliesHtml = '<div class="discussion-replies">';
        discussion.replies.forEach(reply => {
            repliesHtml += renderReplyItem(reply);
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
                    <button class="btn btn-sm btn-outline-primary reply-btn" data-discussion-id="${discussion.hashid}">
                        <i class="fa fa-reply"></i> Balas
                    </button>
                    <button class="btn btn-sm btn-outline-danger delete-discussion-btn" data-discussion-id="${discussion.hashid}" ${deleteButtonStyle}>
                        <i class="fa fa-trash"></i> Hapus
                    </button>
                </div>
            </div>
            ${repliesHtml}
        </div>
    `;
}

function renderReplyItem(reply) {
    const userRole = reply.user?.userable ?
        (reply.user.userable.constructor.name === 'Teacher' ? 'Guru' : 'Siswa') :
        'User';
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

function submitDiscussion() {
    const discussionContent = document.getElementById('discussionContent');
    if (!discussionContent || !discussionContent.value.trim()) return;

    const courseId = getCourseId();
    const teachingMaterialId = getTeachingMaterialId();

    if (!courseId || !teachingMaterialId || !currentVideoId) {
        console.error('Missing IDs for discussion submission');
        return;
    }

    const submitBtn = document.getElementById('submitDiscussion');
    if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Mengirim...';
    }

    fetch(`/student/${courseId}/teaching-materials/${teachingMaterialId}/video-course-detail/${currentVideoId}/discussions`, {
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
            document.getElementById('charCount').textContent = '0';
            loadDiscussions(); // Reload discussions
        } else {
            alert('Error: ' + (data.message || 'Gagal mengirim komentar'));
        }
    })
    .catch(error => {
        console.error('Error submitting discussion:', error);
        alert('Error: Gagal mengirim komentar');
    })
    .finally(() => {
        if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fa fa-paper-plane"></i> Kirim Komentar';
        }
    });
}

function updateDiscussionCount(count) {
    const discussionCount = document.getElementById('discussionCount');
    if (discussionCount) {
        discussionCount.textContent = count;
    }
}

function checkCanDeleteDiscussion(discussion) {
    // Get current user ID from meta tag or global variable
    const currentUserId = document.querySelector('meta[name="user-id"]')?.getAttribute('content');
    if (!currentUserId) return false;

    // User can delete their own discussions
    return discussion.user_id == currentUserId;
}

function showReplyForm(discussionId) {
    // Check if reply form already exists
    const existingForm = document.querySelector(`[data-parent-discussion="${discussionId}"]`);
    if (existingForm) {
        existingForm.remove();
        return;
    }

    // Create reply form
    const replyForm = document.createElement('div');
    replyForm.className = 'reply-form';
    replyForm.setAttribute('data-parent-discussion', discussionId);
    replyForm.innerHTML = `
        <div class="mb-3">
            <textarea class="form-control reply-content" rows="3" placeholder="Tulis balasan Anda..." maxlength="1000"></textarea>
            <div class="form-text">
                <span class="reply-char-count">0</span>/1000 karakter
            </div>
        </div>
        <div class="text-end">
            <button type="button" class="btn btn-secondary btn-sm cancel-reply-btn">Batal</button>
            <button type="button" class="btn btn-primary btn-sm submit-reply-btn" data-parent-id="${discussionId}">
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
        const replyContent = replyForm.querySelector('.reply-content');
        const charCount = replyForm.querySelector('.reply-char-count');

        replyContent.addEventListener('input', function() {
            charCount.textContent = this.value.length;
        });

        // Add event listeners for buttons
        replyForm.querySelector('.cancel-reply-btn').addEventListener('click', function() {
            replyForm.remove();
        });

        replyForm.querySelector('.submit-reply-btn').addEventListener('click', function() {
            submitReply(discussionId, replyContent.value.trim());
        });
    }
}

function submitReply(parentDiscussionId, content) {
    if (!content) {
        alert('Konten balasan tidak boleh kosong');
        return;
    }

    const courseId = getCourseId();
    const teachingMaterialId = getTeachingMaterialId();

    if (!courseId || !teachingMaterialId || !currentVideoId) {
        console.error('Missing IDs for reply submission');
        return;
    }

    const submitBtn = document.querySelector(`[data-parent-id="${parentDiscussionId}"]`);
    if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Mengirim...';
    }

    fetch(`/student/${courseId}/teaching-materials/${teachingMaterialId}/video-course-detail/${currentVideoId}/discussions`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            content: content,
            parent_id: parentDiscussionId // Sending hashid, controller will convert to regular ID
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Remove the reply form
            const replyForm = document.querySelector(`[data-parent-discussion="${parentDiscussionId}"]`);
            if (replyForm) {
                replyForm.remove();
            }

            // Reload discussions to show the new reply
            loadDiscussions();
        } else {
            alert('Error: ' + (data.message || 'Gagal mengirim balasan'));
        }
    })
    .catch(error => {
        console.error('Error submitting reply:', error);
        alert('Error: Gagal mengirim balasan');
    })
    .finally(() => {
        if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fa fa-paper-plane"></i> Kirim Balasan';
        }
    });
}

function deleteDiscussion(discussionId) {
    if (!confirm('Apakah Anda yakin ingin menghapus diskusi ini?')) {
        return;
    }

    const courseId = getCourseId();
    const teachingMaterialId = getTeachingMaterialId();

    if (!courseId || !teachingMaterialId || !currentVideoId) {
        console.error('Missing IDs for discussion deletion');
        return;
    }

    fetch(`/student/${courseId}/teaching-materials/${teachingMaterialId}/video-course-detail/${currentVideoId}/discussions/${discussionId}`, {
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
            const discussionsList = document.getElementById('discussionsList');
            const remainingDiscussions = discussionsList.querySelectorAll('.discussion-item').length;
            updateDiscussionCount(remainingDiscussions);

            // Show success message
            alert('Diskusi berhasil dihapus');
        } else {
            alert('Error: ' + (data.message || 'Gagal menghapus diskusi'));
        }
    })
    .catch(error => {
        console.error('Error deleting discussion:', error);
        alert('Error: Gagal menghapus diskusi');
    });
}

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    initStudentVideoCourse();
});

// Also try immediate initialization in case DOM is already loaded
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initStudentVideoCourse);
} else {
    initStudentVideoCourse();
}

} // End of module wrapper
