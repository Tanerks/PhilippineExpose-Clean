// References to DOM elements
const prevBtn = document.querySelector("#prev-btn");
const nextBtn = document.querySelector("#next-btn");
const book = document.querySelector("#book");

const paper1 = document.querySelector("#p1");
const paper2 = document.querySelector("#p2");
const paper3 = document.querySelector("#p3");
const paper4 = document.querySelector("#p4"); // Added reference to paper4

// Event listeners
prevBtn.addEventListener("click", goPrevious);
nextBtn.addEventListener("click", goNext);

// Business Logic
let currentState = 1;
let numOfPapers = 4; // Updated numOfPapers
let maxState = numOfPapers + 1;

function openBook() {
  book.style.transform = "translateX(50%)";
  prevBtn.style.transform = "translateX(-180px)";
  nextBtn.style.transform = "translateX(180px)";
}

function closeBook(isFirstPage) {
  if (isFirstPage) {
    book.style.transform = "translateX(0%)";
  } else {
    book.style.transform = "translateX(100%)";
  }
  prevBtn.style.transform = "translateX(0px)";
  nextBtn.style.transform = "translateX(0px)";
}

function goNext() {
  if (currentState < maxState) {
    switch (currentState) {
      case 1:
        openBook();
        paper1.classList.add("flipped");
        paper1.style.zIndex = 1;
        break;
      case 2:
        paper2.classList.add("flipped");
        paper2.style.zIndex = 2;
        break;
      case 3:
        paper3.classList.add("flipped");
        paper3.style.zIndex = 3;
        break;
      case 4: // Added case for the fourth page
        closeBook(false); // Adjust as needed for the final page view
        paper4.classList.add("flipped");
        paper4.style.zIndex = 4;
        break;
      default:
        throw new Error("unknown state");
    }

    currentState++;
  }
}

function goPrevious() {
  if (currentState > 1) {
    switch (currentState) {
      case 2:
        closeBook(true);
        paper1.classList.remove("flipped");
        paper1.style.zIndex = 4; // Adjust z-index as needed
        break;
      case 3:
        paper2.classList.remove("flipped");
        paper2.style.zIndex = 3; // Adjust z-index as needed
        break;
      case 4:
        paper3.classList.remove("flipped");
        paper3.style.zIndex = 2; // Adjust z-index as needed
        openBook(); // Adjust as needed for the transition
        break;
      case 5: // Added case for going back from the fourth page
        openBook(); // Adjust as needed
        paper4.classList.remove("flipped");
        paper4.style.zIndex = 1; // Adjust z-index as needed
        break;
    }

    currentState--;
  }
}
