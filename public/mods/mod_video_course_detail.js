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
