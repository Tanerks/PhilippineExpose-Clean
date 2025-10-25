document.addEventListener("DOMContentLoaded", () => {
  const readMoreLink = document.querySelector(".read-more-link");
  const fullText = document.querySelector(".full-text");
  const initialText = document.querySelector(".initial-text");

  if (readMoreLink && fullText && initialText) {
    readMoreLink.addEventListener("click", (event) => {
      event.preventDefault();
      fullText.classList.toggle("expanded");
      readMoreLink.textContent = fullText.classList.contains("expanded")
        ? "Read Less"
        : "Read More";
      initialText.style.maxHeight = fullText.classList.contains("expanded")
        ? "none"
        : "300px"; // Adjust as needed
    });

    // Initially set initial text height on smaller screens
    if (window.innerWidth <= 768) {
      initialText.style.maxHeight = "300px"; // Adjust as needed
      initialText.style.overflow = "hidden";
    }

    window.addEventListener("resize", () => {
      if (window.innerWidth > 768) {
        fullText.classList.add("expanded");
        fullText.style.maxHeight = "none";
        readMoreLink.style.display = "none";
        initialText.style.maxHeight = "none";
        initialText.style.overflow = "visible";
        readMoreLink.textContent = "Read More"; // Reset text
      } else {
        fullText.classList.remove("expanded");
        fullText.style.maxHeight = "0";
        readMoreLink.style.display = "block";
        initialText.style.maxHeight = "5000px"; // Adjust as needed
        initialText.style.overflow = "hidden";
        readMoreLink.textContent = "Read More"; // Ensure it says "Read More" initially
      }
    });
  }
});
