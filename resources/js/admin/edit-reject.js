export default function editRequestsAdmin() {
    return {
        rejectFormId: null,
        rejectionReason: "",
        loading: false,

        showRejectForm(id) {
            this.rejectFormId = id;
            this.rejectionReason = "";
        },

        cancelRejectForm() {
            this.rejectFormId = null;
            this.rejectionReason = "";
        },

        async submitReject(event) {
            // Prevent default form submission
            event.preventDefault();

            const reason = this.rejectionReason.trim();
            if (!reason) {
                alert("Please enter a rejection reason.");
                return;
            }

            const csrfToken = document.querySelector(
                'meta[name="csrf-token"]'
            )?.content;

            if (!csrfToken) {
                alert("CSRF token not found. Refresh the page.");
                return;
            }

            this.loading = true;

            try {
                const res = await fetch(
                    `/admin/edit-requests/${this.rejectFormId}/reject`,
                    {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": csrfToken,
                        },
                        body: JSON.stringify({ edit_rejection_reason: reason }),
                    }
                );

                if (!res.ok) throw new Error("Request failed");

                // Remove the row from table
                document.getElementById(`event-${this.rejectFormId}`)?.remove();

                // Reset form
                this.cancelRejectForm();

                // Flash message
                const flash = document.getElementById("flash-message");
                if (flash) {
                    flash.textContent = "Edit request rejected.";
                    flash.classList.remove("hidden");
                    setTimeout(() => flash.classList.add("hidden"), 3000);
                }
            } catch (err) {
                console.error(err);
                alert("Failed to reject edit request.");
            } finally {
                this.loading = false;
            }
        },
    };
}

window.editRequestsAdmin = editRequestsAdmin;
