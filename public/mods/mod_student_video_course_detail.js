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

  // Track watch time
  var videoStartTime = null;
  var watchTimeInterval = null;
  var totalWatchedSeconds = 0;
  var isTabVisible = true;
  var isVideoPlaying = false;
  var youtubePlayer = null;
  var timerPausedAt = null;
  var accumulatedPauseTime = 0;

  function showModal(title, message, type = 'info') {
    Swal.fire({
      title: title,
      text: message,
      icon: type,
      confirmButtonText: 'Tutup',
      confirmButtonColor: '#556ee6'
    });
  }

  function showConfirmModal(title, message, onConfirm) {
    Swal.fire({
      title: title,
      text: message,
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#d33',
      cancelButtonColor: '#6c757d',
      confirmButtonText: 'Ya, Hapus',
      cancelButtonText: 'Batal'
    }).then((result) => {
      if (result.isConfirmed && typeof onConfirm === 'function') {
        onConfirm();
      }
    });
  }

  function initVisibilityTracking() {
    document.addEventListener('visibilitychange', function() {
      isTabVisible = !document.hidden;
      
      if (!isTabVisible) {
        let videoPaused = false;
        
        if (youtubePlayer && typeof youtubePlayer.pauseVideo === 'function') {
          try {
            const playerState = youtubePlayer.getPlayerState();

            if (playerState === 1) {
              youtubePlayer.pauseVideo();
              videoPaused = true;
            }
          } catch (error) {
            // Silent error handling
          }
        }
        
        if (!videoPaused) {
          const videoElements = document.querySelectorAll('.video-content-wrapper video');
          videoElements.forEach(video => {
            if (!video.paused) {
              video.pause();
              videoPaused = true;
            }
          });
        }
        
        if (!timerPausedAt && isVideoPlaying) {
          timerPausedAt = Date.now();
        }
        
        isVideoPlaying = false;
        
      } else {
        if (timerPausedAt) {
          const pauseDuration = Math.floor((Date.now() - timerPausedAt) / 1000);
          accumulatedPauseTime += pauseDuration;
          timerPausedAt = null;
        }
      }
    });
  }

  function loadYouTubeAPI() {
    if (typeof YT !== 'undefined' && YT.loaded) {
      return; // Already loaded
    }
    
    const tag = document.createElement('script');
    tag.src = 'https://www.youtube.com/iframe_api';
    const firstScriptTag = document.getElementsByTagName('script')[0];
    firstScriptTag.parentNode.insertBefore(tag, firstScriptTag);
  }

  
  function initYouTubePlayer() {
    const checkYTReady = setInterval(() => {
      if (typeof YT !== 'undefined' && YT.Player) {
        clearInterval(checkYTReady);
        
        const videoWrapper = document.querySelector('.video-content-wrapper');
        const iframe = videoWrapper ? videoWrapper.querySelector('iframe[src*=\"youtube.com\"]') : null;
        
        if (iframe && iframe.src.includes('youtube.com')) {
          // Ensure iframe has an ID
          if (!iframe.id) {
            iframe.id = 'youtube-player-' + Date.now();
          }
          
          setupIframeErrorHandling(iframe);
          
          try {
            youtubePlayer = new YT.Player(iframe.id, {
              events: {
                'onStateChange': onYouTubePlayerStateChange,
                'onError': onYouTubePlayerError
              }
            });
          } catch (error) {
            setTimeout(() => {
              isVideoPlaying = true;
            }, 2000);
          }
        } else {
          setTimeout(() => {
            isVideoPlaying = true;
          }, 2000);
        }
      }
    }, 100);
    
    // Timeout after 5 seconds if YouTube API doesn't load
    setTimeout(() => {
      clearInterval(checkYTReady);
      if (!youtubePlayer) {
        setTimeout(() => {
          isVideoPlaying = true;
        }, 2000);
      }
    }, 5000);
  }

  function setupIframeErrorHandling(iframe) {
    iframe.addEventListener('error', function() {
      refreshIframe(iframe);
    });
  }

  function refreshIframe(iframe) {
    if (!iframe) return;
    
    const src = iframe.src;
    const parent = iframe.parentNode;
    
    // Add timestamp to force refresh (prevents caching)
    const separator = src.includes('?') ? '&' : '?';
    const newSrc = src + separator + '_t=' + Date.now();
    
    // Clone iframe with new src
    const newIframe = iframe.cloneNode();
    newIframe.src = newSrc;
    
    // Replace old iframe with new one
    parent.replaceChild(newIframe, iframe);
    
    // Reinitialize YouTube player
    setTimeout(() => {
      initYouTubePlayer();
    }, 100);
  }

  function onYouTubePlayerError(event) {
    
    if (event.data === 5 || event.data === 100) {
      // Try to refresh the iframe
      const iframe = document.querySelector('.video-content-wrapper iframe');
      if (iframe) {
        setTimeout(() => {
          refreshIframe(iframe);
        }, 1000);
      }
    }
  }

  function processEmbeddedVideo(embeddedVideo) {
    const tempDiv = document.createElement('div');
    tempDiv.innerHTML = embeddedVideo;
    
    const iframe = tempDiv.querySelector('iframe');
    if (iframe && iframe.src) {
      let src = iframe.src;
      
      // Check if it's a YouTube video
      if (src.includes('youtube.com/embed/')) {
        // Parse URL
        const url = new URL(src);
        
        // Add/update parameters to prevent ad-blocker issues
        url.searchParams.set('enablejsapi', '1');
        url.searchParams.set('origin', window.location.origin);
        url.searchParams.set('rel', '0');
        url.searchParams.set('modestbranding', '1');
        url.searchParams.set('iv_load_policy', '3');
        url.searchParams.set('playsinline', '1');
        
        // Update iframe src
        iframe.src = url.toString();
        
        // Ensure proper attributes
        iframe.setAttribute('allow', 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share');
        iframe.setAttribute('referrerpolicy', 'strict-origin-when-cross-origin');
        iframe.setAttribute('allowfullscreen', '');
        
        // Set proper styling
        if (!iframe.style.width) iframe.style.width = '100%';
        if (!iframe.style.height) iframe.style.height = '100%';
        if (!iframe.style.position) iframe.style.position = 'absolute';
        if (!iframe.style.top) iframe.style.top = '0';
        if (!iframe.style.left) iframe.style.left = '0';
      }
    }
    
    return tempDiv.innerHTML;
  }

  function processInitialVideo() {
    const videoWrapper = document.querySelector('.video-content-wrapper');
    if (videoWrapper) {
      const currentHTML = videoWrapper.innerHTML;
      if (currentHTML && currentHTML.includes('iframe')) {
        videoWrapper.innerHTML = processEmbeddedVideo(currentHTML);
      }
    }
  }

  function onYouTubePlayerStateChange(event) {
    
    if (event.data === YT.PlayerState.PLAYING) {
      isVideoPlaying = true;
      
      // If timer was paused, calculate pause duration
      if (timerPausedAt) {
        const pauseDuration = Math.floor((Date.now() - timerPausedAt) / 1000);
        accumulatedPauseTime += pauseDuration;
        timerPausedAt = null;
      }
    } else if (event.data === YT.PlayerState.PAUSED || event.data === YT.PlayerState.ENDED) {
      isVideoPlaying = false;
      
      // Start tracking pause time
      if (!timerPausedAt) {
        timerPausedAt = Date.now();
      }
    }
  }

  // Simple initialization without class
  function initStudentVideoCourse() {
    initVisibilityTracking();
    
    processInitialVideo();
    
    loadYouTubeAPI();
    
    // Check and unlock videos that should be unlocked on page load
    checkAndUnlockVideosOnLoad();

    // Bind click events to video items - use more specific delegation
    const videoList = document.querySelector('.video-list');
    if (videoList) {
      videoList.addEventListener(
        'click',
        function (e) {
          const videoItem = e.target.closest('.video-item');
          if (videoItem) {
            // ALWAYS prevent default and stop propagation first
            e.preventDefault();
            e.stopPropagation();
            e.stopImmediatePropagation();

            // Check if video is locked - check both class and data attribute
            if (
              videoItem.classList.contains('locked') ||
              videoItem.dataset.locked === 'true'
            ) {
              showModal('Video Terkunci', 'Video ini masih terkunci. Tonton video sebelumnya terlebih dahulu!', 'warning');
              return false;
            }

            playVideo(videoItem);
          }
        },
        true
      ); // Use capture phase to catch event earlier

      // Start tracking the initially active video
      const videoItem = videoList.querySelector('.video-item.active');
      if (videoItem) {
        currentVideoId = videoItem.dataset.videoId;
        startWatchTimeTracking(videoItem);
      }
    }

    // Initialize discussion functionality
    initDiscussionForum();

    // Clean up watch time interval on page unload
    window.addEventListener('beforeunload', () => {
      if (watchTimeInterval) {
        clearInterval(watchTimeInterval);
      }
    });
  }

  function checkAndUnlockVideosOnLoad() {
    // Get all video items
    const videoItems = document.querySelectorAll('.video-item');

    videoItems.forEach((videoItem, index) => {
      // Skip first video (always unlocked)
      if (index === 0) return;

      // Check if current video is locked
      if (
        videoItem.classList.contains('locked') ||
        videoItem.dataset.locked === 'true'
      ) {
        // Check if previous video is completed
        const previousVideo = videoItems[index - 1];
        if (previousVideo && previousVideo.classList.contains('completed')) {
          // Remove locked state
          videoItem.classList.remove('locked');
          videoItem.dataset.locked = 'false';
          videoItem.removeAttribute('data-locked');
          videoItem.style.cursor = 'pointer';

          // Remove lock icon
          const lockIcon = videoItem.querySelector(
            '.fa-lock.video-status-icon'
          );
          if (lockIcon) {
            lockIcon.remove();
          }

          // Remove locked text
          const durationElement = videoItem.querySelector('.video-duration');
          const lockedText = durationElement
            ? durationElement.querySelector('.text-muted')
            : null;
          if (lockedText) {
            lockedText.remove();
          }
        }
      }
    });
  }

  function playVideo(videoItem) {
    // Remove active class from all video items
    document.querySelectorAll('.video-item').forEach((item) => {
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
    const videoWrapper = videoPlayer
      ? videoPlayer.querySelector('.video-content-wrapper')
      : null;

    if (videoPlayer && videoWrapper) {
      // Clear existing content first
      videoWrapper.innerHTML = '';
            videoWrapper.innerHTML = '<div style="display: flex; justify-content: center; align-items: center; height: 400px;"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>';

      setTimeout(() => {
        videoWrapper.innerHTML = processEmbeddedVideo(embeddedVideo);

        setTimeout(() => {
          initYouTubePlayer();
        }, 500);
      }, 100);
    }

    // Update video info
    const titleElement = document.getElementById('currentVideoTitle');
    const descriptionElement = document.getElementById(
      'currentVideoDescription'
    );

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
    
    youtubePlayer = null;
    isVideoPlaying = false;

    // Reset and start watch time tracking
    startWatchTimeTracking(videoItem);

    // Load discussions for the new video
    loadDiscussions();
  }

  function startWatchTimeTracking(videoItem) {
    // Clear any existing interval
    if (watchTimeInterval) {
      clearInterval(watchTimeInterval);
    }

    // Reset watch time
    videoStartTime = Date.now();
    totalWatchedSeconds = 0;
    accumulatedPauseTime = 0;
    timerPausedAt = null;
    isVideoPlaying = false;
    
    initYouTubePlayer();
    
    watchTimeInterval = setInterval(() => {
    
      if (isTabVisible && isVideoPlaying) {
        const currentTime = Date.now();
        const totalElapsed = Math.floor((currentTime - videoStartTime) / 1000);
        totalWatchedSeconds = totalElapsed - accumulatedPauseTime;

        if (totalWatchedSeconds > 0 && totalWatchedSeconds % 5 === 0) {
          trackVideoWatch(videoItem, totalWatchedSeconds);
        }
      } else {

        if (!timerPausedAt) {
          timerPausedAt = Date.now();
        }
      }
    }, 1000);
  }

  function trackVideoWatch(videoItem, timeWatchedSeconds = 0) {
    if (!currentVideoId) return;

    const courseId = getCourseId();
    const teachingMaterialId = getTeachingMaterialId();

    if (!courseId || !teachingMaterialId) {
      return;
    }

    // Send watch event to server
    fetch(
      `/student/${courseId}/teaching-materials/${teachingMaterialId}/video-course-detail/${currentVideoId}/track-progress`,
      {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': document
            .querySelector('meta[name="csrf-token"]')
            .getAttribute('content'),
        },
        body: JSON.stringify({
          time_watched_seconds: timeWatchedSeconds,
        }),
      }
    )
      .then((response) => response.json())
      .then((data) => {
        if (data.success) {
          updateProgressUI(videoItem, data);

          // Check certificate eligibility after video progress update
          setTimeout(() => {
            checkCertificateEligibility();
          }, 500);
        }
      })
      .catch((error) => {
        // Silent error handling
      });
  }

  function updateProgressUI(videoItem, data) {
    // Mark video as watched (completed) only if 3 minutes requirement is met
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
        checkIcon.className =
          'fa fa-check-circle text-success video-status-icon';
        videoItem.insertBefore(checkIcon, videoItem.firstChild);
      }

      // Remove progress bar if exists (video is watched, not in progress)
      const progressContainer = videoItem.querySelector('.video-progress');
      if (progressContainer) {
        progressContainer.remove();
      }
    }

    // Only unlock next video if 3 minutes requirement is met
    if (data.can_unlock_next) {
      unlockNextVideo(videoItem);
    }

    // Update overall progress
    if (data.overall_progress !== undefined) {
      const overallProgressElement = document.getElementById('overallProgress');
      const progressBarElement = document.getElementById('progressBar');

      if (overallProgressElement) {
        overallProgressElement.textContent =
          Math.round(data.overall_progress) + '%';
      }

      if (progressBarElement) {
        progressBarElement.style.width = data.overall_progress + '%';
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

    if (
      nextVideo &&
      (nextVideo.dataset.locked === 'true' ||
        nextVideo.classList.contains('locked'))
    ) {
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
      const lockedText = durationElement
        ? durationElement.querySelector('.text-muted')
        : null;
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

  // Discussion Forum Functions
  function initDiscussionForum() {
    // Character counter for discussion textarea
    const discussionContent = document.getElementById('discussionContent');
    const charCount = document.getElementById('charCount');

    if (discussionContent && charCount) {
      discussionContent.addEventListener('input', function () {
        charCount.textContent = this.value.length;
      });
    }

    // Discussion form submission
    const discussionForm = document.getElementById('discussionForm');
    if (discussionForm) {
      discussionForm.addEventListener('submit', function (e) {
        e.preventDefault();
        submitDiscussion();
      });
    }

    // Load initial discussions
    loadDiscussions();

    // Add event listener for delete and reply buttons
    document.addEventListener('click', function (e) {
      if (e.target.closest('.delete-discussion-btn')) {
        e.preventDefault();
        const discussionId = e.target.closest('.delete-discussion-btn').dataset
          .discussionId;
        deleteDiscussion(discussionId);
      }

      if (e.target.closest('.reply-btn')) {
        e.preventDefault();
        const discussionId =
          e.target.closest('.reply-btn').dataset.discussionId;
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
      return;
    }

    fetch(
      `/student/${courseId}/teaching-materials/${teachingMaterialId}/video-course-detail/${currentVideoId}/discussions`,
      {
        method: 'GET',
        headers: {
          'X-CSRF-TOKEN': document
            .querySelector('meta[name="csrf-token"]')
            .getAttribute('content'),
        },
      }
    )
      .then((response) => response.json())
      .then((data) => {
        if (data.success) {
          renderDiscussions(data.discussions);
          updateDiscussionCount(data.discussions.length);
        }
      })
      .catch((error) => {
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
    discussions.forEach((discussion) => {
      html += renderDiscussionItem(discussion);
    });

    discussionsList.innerHTML = html;
  }

  function renderDiscussionItem(discussion) {
    const isPinned = discussion.is_pinned ? 'pinned' : '';
    const userRole = discussion.user?.userable
      ? discussion.user.userable.constructor.name === 'Teacher'
        ? 'Guru'
        : 'Siswa'
      : 'User';
    const userName =
      discussion.user?.userable?.name || discussion.user?.name || 'Unknown';
    const userInitial = userName.charAt(0).toUpperCase();
    const createdAt = new Date(discussion.created_at).toLocaleString('id-ID', {
      year: 'numeric',
      month: '2-digit',
      day: '2-digit',
      hour: '2-digit',
      minute: '2-digit',
    });
    const isEdited = discussion.is_edited ? ' (diedit)' : '';

    // Check if current user can delete this discussion
    const canDelete = checkCanDeleteDiscussion(discussion);
    const deleteButtonStyle = canDelete ? '' : 'style="display: none;"';

    let repliesHtml = '';
    if (discussion.replies && discussion.replies.length > 0) {
      repliesHtml = '<div class="discussion-replies">';
      discussion.replies.forEach((reply) => {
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
    const userRole = reply.user?.userable
      ? reply.user.userable.constructor.name === 'Teacher'
        ? 'Guru'
        : 'Siswa'
      : 'User';
    const userName =
      reply.user?.userable?.name || reply.user?.name || 'Unknown';
    const userInitial = userName.charAt(0).toUpperCase();
    const createdAt = new Date(reply.created_at).toLocaleString('id-ID', {
      year: 'numeric',
      month: '2-digit',
      day: '2-digit',
      hour: '2-digit',
      minute: '2-digit',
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
      return;
    }

    const submitBtn = document.getElementById('submitDiscussion');
    if (submitBtn) {
      submitBtn.disabled = true;
      submitBtn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Mengirim...';
    }

    fetch(
      `/student/${courseId}/teaching-materials/${teachingMaterialId}/video-course-detail/${currentVideoId}/discussions`,
      {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': document
            .querySelector('meta[name="csrf-token"]')
            .getAttribute('content'),
        },
        body: JSON.stringify({
          content: discussionContent.value.trim(),
        }),
      }
    )
      .then((response) => response.json())
      .then((data) => {
        if (data.success) {
          discussionContent.value = '';
          document.getElementById('charCount').textContent = '0';
          loadDiscussions(); // Reload discussions
        } else {
          showModal('Error', data.message || 'Gagal mengirim komentar', 'error');
        }
      })
      .catch((error) => {
        showModal('Error', 'Gagal mengirim komentar', 'error');
      })
      .finally(() => {
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.innerHTML =
            '<i class="fa fa-paper-plane"></i> Kirim Komentar';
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
    const currentUserId = document
      .querySelector('meta[name="user-id"]')
      ?.getAttribute('content');
    if (!currentUserId) return false;

    // User can delete their own discussions
    return discussion.user_id == currentUserId;
  }

  function showReplyForm(discussionId) {
    // Check if reply form already exists
    const existingForm = document.querySelector(
      `[data-parent-discussion="${discussionId}"]`
    );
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
    const discussionElement = document.querySelector(
      `[data-discussion-id="${discussionId}"]`
    );
    if (discussionElement) {
      let repliesSection = discussionElement.querySelector(
        '.discussion-replies'
      );
      if (!repliesSection) {
        repliesSection = document.createElement('div');
        repliesSection.className = 'discussion-replies';
        discussionElement.appendChild(repliesSection);
      }
      repliesSection.appendChild(replyForm);

      // Add character counter
      const replyContent = replyForm.querySelector('.reply-content');
      const charCount = replyForm.querySelector('.reply-char-count');

      replyContent.addEventListener('input', function () {
        charCount.textContent = this.value.length;
      });

      // Add event listeners for buttons
      replyForm
        .querySelector('.cancel-reply-btn')
        .addEventListener('click', function () {
          replyForm.remove();
        });

      replyForm
        .querySelector('.submit-reply-btn')
        .addEventListener('click', function () {
          submitReply(discussionId, replyContent.value.trim());
        });
    }
  }

  function submitReply(parentDiscussionId, content) {
    if (!content) {
      showModal('Perhatian', 'Konten balasan tidak boleh kosong', 'warning');
      return;
    }

    const courseId = getCourseId();
    const teachingMaterialId = getTeachingMaterialId();

    if (!courseId || !teachingMaterialId || !currentVideoId) {
      return;
    }

    const submitBtn = document.querySelector(
      `[data-parent-id="${parentDiscussionId}"]`
    );
    if (submitBtn) {
      submitBtn.disabled = true;
      submitBtn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Mengirim...';
    }

    fetch(
      `/student/${courseId}/teaching-materials/${teachingMaterialId}/video-course-detail/${currentVideoId}/discussions`,
      {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': document
            .querySelector('meta[name="csrf-token"]')
            .getAttribute('content'),
        },
        body: JSON.stringify({
          content: content,
          parent_id: parentDiscussionId, // Sending hashid, controller will convert to regular ID
        }),
      }
    )
      .then((response) => response.json())
      .then((data) => {
        if (data.success) {
          // Remove the reply form
          const replyForm = document.querySelector(
            `[data-parent-discussion="${parentDiscussionId}"]`
          );
          if (replyForm) {
            replyForm.remove();
          }

          // Reload discussions to show the new reply
          loadDiscussions();
        } else {
          showModal('Error', data.message || 'Gagal mengirim balasan', 'error');
        }
      })
      .catch((error) => {
        showModal('Error', 'Gagal mengirim balasan', 'error');
      })
      .finally(() => {
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.innerHTML =
            '<i class="fa fa-paper-plane"></i> Kirim Balasan';
        }
      });
  }

  function deleteDiscussion(discussionId) {
    showConfirmModal(
      'Konfirmasi Hapus',
      'Apakah Anda yakin ingin menghapus diskusi ini?',
      () => executeDeleteDiscussion(discussionId)
    );
  }

  function executeDeleteDiscussion(discussionId) {
    const courseId = getCourseId();
    const teachingMaterialId = getTeachingMaterialId();

    if (!courseId || !teachingMaterialId || !currentVideoId) {
      return;
    }

    fetch(
      `/student/${courseId}/teaching-materials/${teachingMaterialId}/video-course-detail/${currentVideoId}/discussions/${discussionId}`,
      {
        method: 'DELETE',
        headers: {
          'X-CSRF-TOKEN': document
            .querySelector('meta[name="csrf-token"]')
            .getAttribute('content'),
        },
      }
    )
      .then((response) => response.json())
      .then((data) => {
        if (data.success) {
          // Remove the discussion from UI
          const discussionElement = document.querySelector(
            `[data-discussion-id="${discussionId}"]`
          );
          if (discussionElement) {
            discussionElement.remove();
          }

          // Update discussion count
          const discussionsList = document.getElementById('discussionsList');
          const remainingDiscussions =
            discussionsList.querySelectorAll('.discussion-item').length;
          updateDiscussionCount(remainingDiscussions);

          // Show success message
          showModal('Sukses', 'Diskusi berhasil dihapus', 'success');
        } else {
          showModal('Error', data.message || 'Gagal menghapus diskusi', 'error');
        }
      })
      .catch((error) => {
        showModal('Error', 'Gagal menghapus diskusi', 'error');
      });
  }

  // Certificate Functions
  function checkCertificateEligibility() {
    const courseId = getCourseId();
    const teachingMaterialId = getTeachingMaterialId();

    if (!courseId || !teachingMaterialId) {
      return;
    }

    fetch(
      `/student/${courseId}/teaching-materials/${teachingMaterialId}/certificate/check-eligibility`,
      {
        method: 'GET',
        headers: {
          'X-CSRF-TOKEN': document
            .querySelector('meta[name="csrf-token"]')
            .getAttribute('content'),
        },
      }
    )
      .then((response) => response.json())
      .then((data) => {
        if (data.success && data.is_eligible) {
          showCertificateAlert();
        }
      });
  }

  function showCertificateAlert() {
    // Check if alert already exists
    const existingAlert = document.getElementById('certificateAlert');
    if (existingAlert) {
      return; // Alert already exists
    }

    // Get course and teaching material IDs
    const courseId = getCourseId();
    const teachingMaterialId = getTeachingMaterialId();

    if (!courseId || !teachingMaterialId) {
      return;
    }

    // Create certificate alert
    const alertHtml = `
        <div class="alert bg-success text-white mb-3" id="certificateAlert">
            <i class="fa fa-check-circle me-2"></i><b>SELAMAT!</b> Anda telah menyelesaikan semua video course. Anda dapat mengunduh e-certificate Anda.
            <hr>
            <div class="text-center">
                <a href="/student/${courseId}/teaching-materials/${teachingMaterialId}/certificate/download" class="text-white" target="_blank">
                    <i class="fa fa-download me-2"></i>Unduh E-Certificate
                </a>
            </div>
        </div>
    `;

    // Insert alert at the top of sidebar
    const sidebar = document.querySelector('.col-lg-4');
    if (sidebar) {
      sidebar.insertAdjacentHTML('afterbegin', alertHtml);
    }
  }

  // Initialize when DOM is ready
  document.addEventListener('DOMContentLoaded', function () {
    initStudentVideoCourse();
  });

  // Also try immediate initialization in case DOM is already loaded
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initStudentVideoCourse);
  } else {
    initStudentVideoCourse();
  }
} // End of module wrapper
