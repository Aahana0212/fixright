// Alpine component for the enquiry form. The HTML uses it with x-data="enquiryForm".
document.addEventListener("alpine:init", () => {
  Alpine.data("enquiryForm", () => ({
    sending: false,
    sent: false,
    errors: {}, // one message per field, e.g. { email: "Enter a valid email" }
    problem: "", // a message for the whole form

    async submit(event) {
      const form = event.target;
      this.sending = true;
      this.errors = {};
      this.problem = "";

      try {
        const response = await fetch(enquiryManager.url, {
          method: "POST",
          headers: {
            "Content-Type": "application/json",
            "X-WP-Nonce": enquiryManager.nonce,
          },
          body: JSON.stringify(Object.fromEntries(new FormData(form))),
        });
        const result = await response.json();

        if (response.ok) {
          this.sent = true;
        } else if (result.errors) {
          this.errors = result.errors;
          // Move to the first field that has a mistake.
          form.elements[Object.keys(result.errors)[0]].focus();
        } else if (response.status === 401 || response.status === 403) {
          this.problem = "This page is too old. Refresh it and send again.";
        } else {
          this.problem = result.message || "Your enquiry was not sent. Please try again.";
        }
      } catch {
        this.problem = "Your enquiry was not sent. Check your internet and try again.";
      }

      this.sending = false;
    },
  }));
});
