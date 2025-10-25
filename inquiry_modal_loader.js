// inquiry_modal_loader.js
// Handles fetching the inquiry details via AJAX (Fetch API) and loading them into the modal.

/**
 * Shows a loading state in the modal content area.
 * @param {HTMLElement} targetElement The element to insert the loading spinner into.
 */
function showLoadingState(targetElement) {
  targetElement.innerHTML = `
        <div class="flex flex-col items-center justify-center p-12 text-gray-500">
            <svg class="animate-spin h-8 w-8 text-indigo-500 mb-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            Loading inquiry details...
        </div>
    `;
}

/**
 * Displays an error message in the modal body.
 * @param {string} message The error message to display.
 * @param {HTMLElement} targetElement The element to insert the error into.
 */
function displayErrorState(message, targetElement) {
  targetElement.innerHTML = `
        <div class="p-4 bg-red-100 border-l-4 border-red-500 text-red-700">
            <p class="font-bold">Error Loading Inquiry</p>
            <p>${message}</p>
        </div>
    `;
}

/**
 * Main function to initiate the inquiry modal display.
 * This function must be called from the "View/Reply" button in the dashboard list.
 * @param {number} inquiryId The ID of the inquiry to load.
 */
function showInquiryModal(inquiryId) {
  const modal = document.getElementById("inquiryDetailModal");
  const modalContent = document.getElementById("inquiryModalContent");

  if (!modal || !modalContent) {
    console.error(
      "Modal elements 'inquiryDetailModal' or 'inquiryModalContent' not found."
    );
    return;
  }

  // 1. Show the modal container
  modal.classList.remove("hidden");
  modal.classList.add("flex"); // Assumes Tailwind utility for flex container

  // 2. Show loading state while fetching
  showLoadingState(modalContent);

  // 3. Fetch data from fetch_inquiry_data.php
  fetch(`fetch_inquiry_data.php?id=${inquiryId}`)
    .then((response) => {
      if (!response.ok) {
        // If the PHP script returns an HTTP error (403, 400, 500, etc.)
        return response
          .text()
          .then((text) =>
            Promise.reject(text || `HTTP Error ${response.status}`)
          );
      }
      return response.text();
    })
    .then((html) => {
      // 4. Inject the raw HTML (which contains the full conversation/form)
      modalContent.innerHTML = html;
    })
    .catch((error) => {
      // 5. Display detailed error if the fetch or PHP script failed
      displayErrorState(
        `Could not load inquiry details. ${error}`,
        modalContent
      );
      console.error("Fetch error:", error);
    });
}

/**
 * Attaches event listeners for closing the modal (Tailwind/pure JS approach).
 * This assumes the modal container has the ID 'inquiryDetailModal'.
 */
document.addEventListener("DOMContentLoaded", () => {
  const modal = document.getElementById("inquiryDetailModal");
  if (modal) {
    // Find all elements that dismiss the modal (e.g., the 'x' button or the 'Close' button)
    modal.addEventListener("click", (event) => {
      // Check if the click target or its parent has the dismiss attribute/class
      const isDismissButton = event.target.closest('[data-bs-dismiss="modal"]');

      // Check if the click was directly on the dark overlay (the modal container itself)
      if (isDismissButton || event.target === modal) {
        modal.classList.add("hidden");
        modal.classList.remove("flex");
      }
    });
  }
});
