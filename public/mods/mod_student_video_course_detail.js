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

// Simple initialization without class
function initStudentVideoCourse() {
    // Check and unlock videos that should be unlocked on page load
    checkAndUnlockVideosOnLoad();

    // Bind click events to video items - use more specific delegation
    const videoList = document.querySelector('.video-list');
    if (videoList) {
        videoList.addEventListener('click', function(e) {
            const videoItem = e.target.closest('.video-item');
            if (videoItem) {
                // ALWAYS prevent default and stop propagation first
                e.preventDefault();
                e.stopPropagation();
                e.stopImmediatePropagation();

                // Check if video is locked - check both class and data attribute
                if (videoItem.classList.contains('locked') || videoItem.dataset.locked === 'true') {
                    alert('Video ini masih terkunci. Tonton video sebelumnya terlebih dahulu!');
                    return false;
                }

                playVideo(videoItem);
            }
        }, true); // Use capture phase to catch event earlier
        const videoItem = videoList.querySelector('.video-item.active');
        currentVideoId = videoItem.dataset.videoId;
        trackVideoWatch(videoItem);
    }

    // Initialize discussion functionality
    initDiscussionForum();
}

function checkAndUnlockVideosOnLoad() {
    // Get all video items
    const videoItems = document.querySelectorAll('.video-item');

    videoItems.forEach((videoItem, index) => {
        // Skip first video (always unlocked)
        if (index === 0) return;

        // Check if current video is locked
        if (videoItem.classList.contains('locked') || videoItem.dataset.locked === 'true') {
            // Check if previous video is completed
            const previousVideo = videoItems[index - 1];
            if (previousVideo && previousVideo.classList.contains('completed')) {
                // Remove locked state
                videoItem.classList.remove('locked');
                videoItem.dataset.locked = 'false';
                videoItem.removeAttribute('data-locked');
                videoItem.style.cursor = 'pointer';

                // Remove lock icon
                const lockIcon = videoItem.querySelector('.fa-lock.video-status-icon');
                if (lockIcon) {
                    lockIcon.remove();
                }

                // Remove locked text
                const durationElement = videoItem.querySelector('.video-duration');
                const lockedText = durationElement ? durationElement.querySelector('.text-muted') : null;
                if (lockedText) {
                    lockedText.remove();
                }
            }
        }
    });
}

function playVideo(videoItem) {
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

    // Update video player content
    const videoPlayer = document.getElementById('videoPlayer');
    const videoWrapper = videoPlayer ? videoPlayer.querySelector('.video-content-wrapper') : null;

    if (videoPlayer && videoWrapper) {
        // Clear existing content first
        videoWrapper.innerHTML = '';

        // Add the new embedded video content directly
        videoWrapper.innerHTML = embeddedVideo;

        // Force re-render by temporarily hiding and showing
        videoPlayer.style.display = 'none';
        setTimeout(() => {
            videoPlayer.style.display = 'block';
        }, 10);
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

    // Set current video ID
    currentVideoId = videoItem.dataset.videoId;

    // Track video watch (mark as watched)
    trackVideoWatch(videoItem);

    // Load discussions for the new video
    loadDiscussions();
}

function trackVideoWatch(videoItem) {
    if (!currentVideoId) return;

    const courseId = getCourseId();
    const teachingMaterialId = getTeachingMaterialId();

    if (!courseId || !teachingMaterialId) {
        return;
    }

    // Send watch event to server
    fetch(`/student/${courseId}/teaching-materials/${teachingMaterialId}/video-course-detail/${currentVideoId}/track-progress`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({})
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            updateProgressUI(videoItem, data);

            // Show completion notification
            if (data.is_completed && !videoItem.classList.contains('completed')) {
                showNotification('Video berhasil diselesaikan!', 'success');
            }
        }
    })
    .catch(error => {
        // Silent error handling
    });
}

function updateProgressUI(videoItem, data) {
    // Mark video as watched (completed)
    if (data.is_watched) {
        videoItem.classList.add('completed');

        // Add checkmark icon if not already present (on the right side)
        if (!videoItem.querySelector('.fa-check-circle')) {
            // Remove lock icon if exists
            const lockIcon = videoItem.querySelector('.fa-lock.video-status-icon');
            if (lockIcon) {
                lockIcon.remove();
            }

            // Create checkmark icon at the right side
            const checkIcon = document.createElement('i');
            checkIcon.className = 'fa fa-check-circle text-success video-status-icon';
            videoItem.insertBefore(checkIcon, videoItem.firstChild);
        }

        // Remove progress bar if exists (video is watched, not in progress)
        const progressContainer = videoItem.querySelector('.video-progress');
        if (progressContainer) {
            progressContainer.remove();
        }

        // Unlock next video
        unlockNextVideo(videoItem);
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

        // Update progress detail section
        updateProgressDetailSection(data);
    }
}

function updateProgressDetailSection(data) {
    // Update progress stats
    const courseStats = document.querySelector('.course-stats');
    if (courseStats) {
        const progressStat = courseStats.querySelector('.stat-number');
        if (progressStat) {
            progressStat.textContent = Math.round(data.overall_progress) + '%';
        }
    }

    // Update progress detail card
    const progressDetailCard = document.querySelector('.progress-detail');
    if (progressDetailCard) {
        // Get current video ID
        const currentVideoId = currentVideoId;
        if (currentVideoId) {
            // Find the corresponding progress item
            const progressItems = progressDetailCard.querySelectorAll('.video-progress-item');
            progressItems.forEach(item => {
                const videoTitle = item.querySelector('.video-title-small');
                if (videoTitle && videoTitle.textContent.includes(currentVideoId)) {
                    // Update status to completed
                    item.classList.add('completed');

                    // Update icon
                    const icon = item.querySelector('.progress-icon i');
                    if (icon) {
                        icon.className = 'fa fa-check-circle text-success';
                    }

                    // Update status badge
                    const statusBadge = item.querySelector('.progress-status .badge');
                    if (statusBadge) {
                        statusBadge.className = 'badge bg-success';
                        statusBadge.textContent = 'Selesai';
                    }

                    // Add completion timestamp
                    const timestamp = item.querySelector('.text-muted');
                    if (timestamp) {
                        const now = new Date();
                        const formattedDate = now.toLocaleDateString('id-ID') + ' ' + now.toLocaleTimeString('id-ID', {hour: '2-digit', minute: '2-digit'});
                        timestamp.innerHTML = `<i class="fa fa-clock"></i> Selesai: ${formattedDate}`;
                    }
                }
            });
        }
    }
}

function unlockNextVideo(currentVideoItem) {
    // Find next video item
    let nextVideo = currentVideoItem.nextElementSibling;

    // Skip non-video elements
    while (nextVideo && !nextVideo.classList.contains('video-item')) {
        nextVideo = nextVideo.nextElementSibling;
    }

    if (nextVideo && (nextVideo.dataset.locked === 'true' || nextVideo.classList.contains('locked'))) {
        // Remove locked state - IMPORTANT: remove both class and data attribute
        nextVideo.classList.remove('locked');
        nextVideo.dataset.locked = 'false';
        nextVideo.removeAttribute('data-locked'); // Also remove attribute

        // Force re-enable cursor
        nextVideo.style.cursor = 'pointer';

        // Update UI elements - remove lock icon from status position
        const lockIcon = nextVideo.querySelector('.fa-lock.video-status-icon');
        if (lockIcon) {
            lockIcon.remove();
        }

        const durationElement = nextVideo.querySelector('.video-duration');
        const lockedText = durationElement ? durationElement.querySelector('.text-muted') : null;
        if (lockedText) {
            lockedText.remove();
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
    initProgressRefresh();
});

// Also try immediate initialization in case DOM is already loaded
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initStudentVideoCourse);
} else {
    initStudentVideoCourse();
}

// Initialize progress refresh functionality
function initProgressRefresh() {
    const refreshBtn = document.getElementById('refreshProgressBtn');
    if (refreshBtn) {
        refreshBtn.addEventListener('click', function() {
            refreshProgressData();
        });
    }
}

function refreshProgressData() {
    const courseId = getCourseId();
    const teachingMaterialId = getTeachingMaterialId();

    if (!courseId || !teachingMaterialId) {
        console.error('Missing course or teaching material ID for progress refresh');
        return;
    }

    const refreshBtn = document.getElementById('refreshProgressBtn');
    if (refreshBtn) {
        refreshBtn.disabled = true;
        refreshBtn.innerHTML = '<i class="fa fa-spinner fa-spin"></i>';
    }

    fetch(`/student/${courseId}/teaching-materials/${teachingMaterialId}/detailed-progress`, {
        method: 'GET',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            updateProgressDetailFromAPI(data);
            showNotification('Progress berhasil diperbarui!', 'success');
        } else {
            showNotification('Gagal memperbarui progress', 'error');
        }
    })
    .catch(error => {
        console.error('Error refreshing progress:', error);
        showNotification('Error: Gagal memperbarui progress', 'error');
    })
    .finally(() => {
        if (refreshBtn) {
            refreshBtn.disabled = false;
            refreshBtn.innerHTML = '<i class="fa fa-refresh"></i>';
        }
    });
}

function updateProgressDetailFromAPI(data) {
    // Update course stats
    const courseStats = document.querySelector('.course-stats');
    if (courseStats) {
        const progressStat = courseStats.querySelector('.stat-number');
        if (progressStat) {
            progressStat.textContent = Math.round(data.overall_progress) + '%';
        }
    }

    // Update progress bar
    const progressBar = document.getElementById('progressBar');
    if (progressBar) {
        progressBar.style.width = data.overall_progress + '%';
    }

    // Update progress stats in detail section
    const progressStats = document.querySelectorAll('.progress-stat .stat-number');
    if (progressStats.length >= 3) {
        progressStats[0].textContent = data.watched_videos; // Selesai
        progressStats[1].textContent = data.unwatched_videos; // Belum
        progressStats[2].textContent = data.total_videos; // Total
    }

    // Update individual video progress
    const progressItems = document.querySelectorAll('.video-progress-item');
    progressItems.forEach((item, index) => {
        if (data.progress_data && data.progress_data[index]) {
            const videoData = data.progress_data[index];
            const isWatched = videoData.is_watched;

            // Update item class
            if (isWatched) {
                item.classList.add('completed');
            } else {
                item.classList.remove('completed');
            }

            // Update icon
            const icon = item.querySelector('.progress-icon i');
            if (icon) {
                icon.className = isWatched ? 'fa fa-check-circle text-success' : 'fa fa-circle text-muted';
            }

            // Update status badge
            const statusBadge = item.querySelector('.progress-status .badge');
            if (statusBadge) {
                if (isWatched) {
                    statusBadge.className = 'badge bg-success';
                    statusBadge.textContent = 'Selesai';
                } else {
                    statusBadge.className = 'badge bg-secondary';
                    statusBadge.textContent = 'Belum';
                }
            }

            // Update timestamp
            const timestamp = item.querySelector('.text-muted');
            if (timestamp) {
                if (isWatched && videoData.watched_at) {
                    const watchedDate = new Date(videoData.watched_at);
                    const formattedDate = watchedDate.toLocaleDateString('id-ID') + ' ' + watchedDate.toLocaleTimeString('id-ID', {hour: '2-digit', minute: '2-digit'});
                    timestamp.innerHTML = `<i class="fa fa-clock"></i> Selesai: ${formattedDate}`;
                } else {
                    timestamp.innerHTML = '';
                }
            }
        }
    });
}

} // End of module wrapper
