if (typeof api == "undefined") {
    let api = null;
}

api = new JitsiMeetExternalAPI("meet.jit.si", {
    roomName: $("#room-name").val(),
    parentNode: document.querySelector("#meet"),
    userInfo: {
        email: $("#email").val(),
        displayName: $("#name").val(),
    },
});
