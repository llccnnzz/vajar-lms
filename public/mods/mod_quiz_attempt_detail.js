// Quiz Attempt Detail Module
$(document).ready(function() {
    $('.grade-btn').click(function() {
        const answerId = $(this).data('answer-id');
        const attemptId = $(this).data('attempt-id');
        const quizId = $(this).data('quiz-id');
        const courseId = $(this).data('course-id');
        const pointsEarned = $(`#points_${answerId}`).val();

        if (!pointsEarned || pointsEarned < 0) {
            alert('Masukkan nilai yang valid');
            return;
        }

        const button = $(this);
        const originalText = button.html();
        button.prop('disabled', true).html('<i class="bx bx-loader-alt bx-spin"></i> Memproses...');

        const ajaxUrl = `/teacher/classroom/${courseId}/quizzes/${quizId}/attempt/${attemptId}/grade`;

        $.ajax({
            url: ajaxUrl,
            method: 'POST',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                answer_id: answerId,
                points_earned: pointsEarned
            },
            success: function(response) {
                if (typeof showToast === 'function') {
                    showToast('success', response.message);
                } else {
                    alert('Success: ' + response.message);
                }

                // Update statistic card - Skor
                $('.card.bg-light .text-primary').text(response.new_score);

                // Update statistic card - Total Poin
                if (response.new_total_points) {
                    $('.card.bg-light .text-info').text(response.new_total_points);
                }

                // Update statistic card - Persentase
                const percentageElement = $('.card.bg-light .text-success, .card.bg-light .text-danger');
                percentageElement.text(response.new_percentage + '%');
                percentageElement.removeClass('text-success text-danger')
                               .addClass(response.new_percentage >= 70 ? 'text-success' : 'text-danger');

                // Update badges - find specific badges by their content
                const accordionItem = button.closest('.accordion-item');
                const badges = accordionItem.find('.badge');

                // Update status badge (first badge - Benar/Salah)
                const statusBadge = badges.eq(0);
                if (pointsEarned > 0) {
                    statusBadge.removeClass('bg-danger').addClass('bg-success').text('Benar');
                } else {
                    statusBadge.removeClass('bg-success').addClass('bg-danger').text('Salah');
                }

                // Update points earned badge (third badge - poin yang didapat)
                const pointsEarnedBadge = badges.eq(2);
                pointsEarnedBadge.text(pointsEarned + ' poin');

                // Update card styling
                const card = button.closest('.answer-card');
                card.removeClass('correct incorrect pending');
                if (pointsEarned > 0) {
                    card.addClass('correct');
                } else {
                    card.addClass('incorrect');
                }
            },
            error: function(xhr) {
                let errorMessage = 'Terjadi kesalahan saat menyimpan nilai';

                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMessage = xhr.responseJSON.message;
                } else if (xhr.status === 422) {
                    errorMessage = 'Data tidak valid';
                } else if (xhr.status === 403) {
                    errorMessage = 'Tidak memiliki izin untuk melakukan aksi ini';
                } else if (xhr.status === 404) {
                    errorMessage = 'Data tidak ditemukan';
                }

                if (typeof showToast === 'function') {
                    showToast('error', errorMessage);
                } else {
                    alert('Error: ' + errorMessage);
                }
            },
            complete: function() {
                button.prop('disabled', false).html(originalText);
            }
        });
    });
});
