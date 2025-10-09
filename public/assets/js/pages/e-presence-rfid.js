$(async function () {
    updateDateTime();
    setInterval(() => {
        updateDateTime();
    }, 1000);

    let studentId = ''

    window.addEventListener("keydown", function(event) {

    });

    window.addEventListener("keydown", async function(event) {
        if (event.key === "Enter") {
            try {
                await presence(studentId);
            } catch (err) {
                console.log(err);
            } finally {
                studentId = ''
            }
        } else {
            studentId += event.key;
        }
    });
});

async function presence(studentId) {
    try {
        const data = await $.ajax({
            url: `${$("meta[name=base-url]").attr("content")}/e-presence/rfid/presence`,
            method: "post",
            headers: {
                'X-CSRF-TOKEN': $("meta[name=csrf-token]").attr("content")
            },
            data: { studentId },
        });

        if (data.status === 'success') {
            showSuccessMessage(`Selamat Datang, ${obsecureName(data.student.name)}`);
        } else {
            showErrorMessage(data.message);
        }
    } catch (err) {
        showErrorMessage(err.responseJSON.message);
        console.log('err', err);
    } finally {
        studentId = ''
    }
}

function updateDateTime() {
    $(".date").html(moment().format("DD-MM-YYYY"));
    $(".time").html(moment().format("HH:mm:ss"));
}

const showSuccessMessage = (message = null) => {
    // Reset animation
    $('.presence-error').addClass('d-none');
    $('.presence-success').removeClass('d-none');

    if (message) {
        $('.success-message').html(message);
    }

    setTimeout(() => {
        $('.presence-success').addClass('d-none');
    }, 1000);
};

const showErrorMessage = (message = null) => {
    if (message) {
        $('.error-reason').html(message);
    }

    $('.presence-success').addClass('d-none');
    $('.presence-error').removeClass('d-none');

    setTimeout(() => {
        $('.presence-error').addClass('d-none');
    }, 1000);
};

const obsecureName = (name) => {
    return name.split(' ').map(word => word.charAt(0) + '*'.repeat(word.length - 1)).join(' ');
}

const showToast = (type, msg) => {
    var el =
        type == "primary"
            ? "#toast-primary"
            : type == "success"
            ? "#toast-success"
            : type == "warning"
            ? "#toast-warning"
            : type == "danger"
            ? "#toast-danger"
            : null;

    $(".toast-body").html(msg);

    if (el != null) {
        new bootstrap.Toast(el).show();
    } else {
        console.error("toast type is not null");
    }
};
