const navToggle = document.querySelector(".nav__toggle");
const navMenu = document.querySelector(".nav__menu");

if (navToggle && navMenu) {
  navToggle.addEventListener("click", () => {
    const isOpen = navMenu.classList.toggle("is-open");
    navToggle.setAttribute("aria-expanded", String(isOpen));
  });
}

const animalSearch = document.getElementById("animal-search");
const animalGrid = document.getElementById("animal-grid");

if (animalSearch && animalGrid) {
  const animalCards = animalGrid.querySelectorAll("[data-animal-card]");

  animalSearch.addEventListener("input", () => {
    const query = animalSearch.value.trim().toLowerCase();

    animalCards.forEach((card) => {
      if (query === "") {
        card.hidden = false; // kur fusha është bosh, shfaq të gjitha
      } else {
        const keywords = (card.dataset.keywords || "").toLowerCase();
        card.hidden = !keywords.includes(query);
      }
    });
  });

  animalSearch.addEventListener("search", () => {
    if (animalSearch.value === "") {
      animalCards.forEach((card) => { card.hidden = false; });
    }
  });
}

const concernSearch = document.getElementById("concern-search");
const concernEmpty = document.getElementById("concern-empty");

if (concernSearch) {
  const concernCards = document.querySelectorAll("[data-concern-card]");

  concernSearch.addEventListener("input", () => {
    const query = concernSearch.value.trim().toLowerCase();
    let anyVisible = false;

    concernCards.forEach((card) => {
      if (query === "") {
        card.hidden = false;
        anyVisible = true;
      } else {
        const keywords = (card.dataset.keywords || "").toLowerCase();
        const matches = keywords.includes(query);
        card.hidden = !matches;
        if (matches) anyVisible = true;
      }
    });

    if (concernEmpty) {
      concernEmpty.hidden = query === "" || anyVisible;
    }
  });

  concernSearch.addEventListener("search", () => {
    if (concernSearch.value === "") {
      document.querySelectorAll("[data-concern-card]").forEach((card) => { card.hidden = false; });
      if (concernEmpty) concernEmpty.hidden = true;
    }
  });
}

const tipButtons = document.querySelectorAll(".tip");
const tipMessage = document.getElementById("tip-message");

if (tipButtons.length > 0 && tipMessage) {
  tipButtons.forEach((btn) => {
    btn.addEventListener("click", () => {
      tipButtons.forEach((b) => b.classList.remove("is-active"));
      btn.classList.add("is-active");
      tipMessage.textContent = btn.dataset.tip || "";
    });
  });
}

const faqSearch = document.getElementById("faq-search");

if (faqSearch) {
  const faqCards = document.querySelectorAll("[data-faq-card]");

  faqSearch.addEventListener("input", () => {
    const query = faqSearch.value.trim().toLowerCase();
    faqCards.forEach((card) => {
      if (query === "") {
        card.hidden = false;
      } else {
        const keywords = (card.dataset.keywords || "").toLowerCase();
        const text = card.textContent.toLowerCase();
        card.hidden = !keywords.includes(query) && !text.includes(query);
      }
    });
  });
}

const petOwnerSelect = document.querySelector("[data-client-pets-select]");
const petSummary = document.querySelector("[data-client-pets-summary]");
const petNameInput = document.querySelector("[data-pet-name-input]");
const petSpeciesInput = document.querySelector("[data-pet-species-input]");
const petBreedInput = document.querySelector("[data-pet-breed-input]");
const petBirthdateInput = document.querySelector("[data-pet-birthdate-input]");

function calculateAge(birthdate) {
  if (!birthdate) return "moshë e panjohur";
  const born = new Date(`${birthdate}T00:00:00`);
  if (Number.isNaN(born.getTime())) return "moshë e panjohur";
  const today = new Date();
  let years = today.getFullYear() - born.getFullYear();
  const monthDiff = today.getMonth() - born.getMonth();
  if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < born.getDate())) years -= 1;
  return years <= 0 ? "më pak se 1 vjeç" : `${years} vjeç`;
}

if (petOwnerSelect && petSummary) {
  petOwnerSelect.addEventListener("change", () => {
    const selected = petOwnerSelect.selectedOptions[0];
    const pets = JSON.parse(selected?.dataset.pets || "[]");

    if (pets.length === 0) {
      petSummary.innerHTML = "<p>Ky klient nuk ka kafshë të regjistruara ende.</p>";
      return;
    }

    petSummary.innerHTML = pets.map((pet, index) => `
      <button class="pet-autofill-card" type="button" data-pet-index="${index}">
        <strong>${pet.name}</strong>
        <span>Lloji: ${pet.species || "-"}</span>
        <span>Raca: ${pet.breed || "-"}</span>
        <span>Mosha: ${calculateAge(pet.birthdate)}</span>
      </button>
    `).join("");

    petSummary.querySelectorAll("[data-pet-index]").forEach((button) => {
      button.addEventListener("click", () => {
        const pet = pets[Number(button.dataset.petIndex)];
        if (petNameInput) petNameInput.value = pet.name || "";
        if (petSpeciesInput) petSpeciesInput.value = pet.species || "";
        if (petBreedInput) petBreedInput.value = pet.breed || "";
        if (petBirthdateInput) petBirthdateInput.value = pet.birthdate || "";
      });
    });
  });
}

document.querySelectorAll("[data-payment-form]").forEach((form) => {
  const methodSelect = form.querySelector("[data-payment-method]");
  const cardFields = form.querySelector("[data-card-fields]");
  if (!methodSelect || !cardFields) return;

  methodSelect.addEventListener("change", () => {
    cardFields.hidden = methodSelect.value !== "credit_card";
  });
});