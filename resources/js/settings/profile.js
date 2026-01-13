document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById("profileForm");
    const profilePicInput = document.getElementById("profilePicInput");
    const avatarPreview = document.getElementById("avatarPreview");
    const removeProfilePicture = document.getElementById(
        "removeProfilePicture"
    );

    const uploadBtn = document.getElementById("uploadBtn");
    const removeBtn = document.getElementById("removeBtn");

    uploadBtn.addEventListener("click", () => {
        if (!form.classList.contains("hidden")) {
            profilePicInput.click();
        }
    });

    removeBtn.addEventListener("click", () => {
        avatarPreview.src = avatarPreview.dataset.defaultAvatar;
        profilePicInput.value = "";
        removeProfilePicture.value = "1";
    });

    profilePicInput.addEventListener("change", (event) => {
        if (event.target.files && event.target.files[0]) {
            avatarPreview.src = URL.createObjectURL(event.target.files[0]);
            removeProfilePicture.value = "0";
        }
    });
});
