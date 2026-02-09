const characters = [
  {
    name: "Carlota",
    role: "Echo Warrior",
    description:
      "A fierce fighter with command over echoing resonance. Carlota strikes with precision and leaves her enemies bewildered by her powerful echo-based attacks. Her tactical expertise makes her invaluable in team battles.",
    rarity: "⭐⭐⭐⭐",
    element: "Echo",
    class: "DPS",
  },
  {
    name: "Iuno",
    role: "Celestial Guardian",
    description:
      "Elegant and powerful, Iuno harnesses the energy of the cosmos. Her dual resonance abilities make her a versatile fighter capable of both offense and support. She shines brightest when the odds are against you.",
    rarity: "⭐⭐⭐⭐⭐",
    element: "Celestial",
    class: "Support",
  },
  {
    name: "Galbrena",
    role: "Infernal Sorceress",
    description:
      "Master of flame and destruction, Galbrena commands infernal powers with unparalleled skill. Her devastating area attacks and control over fire make her a formidable DPS character. She burns brightly on the battlefield.",
    rarity: "⭐⭐⭐⭐",
    element: "Flame",
    class: "DPS",
  },
  {
    name: "Carthe",
    role: "Frost Sentinel",
    description:
      "With the power to freeze enemies in their tracks, Carthe controls the icy winds with grace. Her support abilities and crowd control make her invaluable to any team. She stands as an impenetrable wall of frost.",
    rarity: "⭐⭐⭐⭐",
    element: "Frost",
    class: "Tank",
  },
  {
    name: "Shorekeeper",
    role: "Ethereal Healer",
    description:
      "A mystical healer blessed by the shores, Shorekeeper mends wounds and protects her allies. Her serene presence brings hope to the darkest battles. She is the pillar upon which victory stands.",
    rarity: "⭐⭐⭐⭐⭐",
    element: "Water",
    class: "Healer",
  },
]

let currentSlide = 0
let autoplayInterval

function showSlide(n) {
  const slides = document.querySelectorAll(".carousel-slide")
  const indicators = document.querySelectorAll(".indicator")

  if (n >= slides.length) currentSlide = 0
  if (n < 0) currentSlide = slides.length - 1

  slides.forEach((slide) => slide.classList.remove("active"))
  indicators.forEach((ind) => ind.classList.remove("active"))

  slides[currentSlide].classList.add("active")
  indicators[currentSlide].classList.add("active")

  // Update character info
  const char = characters[currentSlide]
  document.getElementById("character-name").textContent = char.name
  document.getElementById("character-role").textContent = char.role
  document.getElementById("character-description").textContent = char.description
  document.getElementById("char-rarity").textContent = char.rarity
  document.getElementById("char-element").textContent = char.element
  document.getElementById("char-class").textContent = char.class
}

function nextSlide() {
  currentSlide++
  showSlide(currentSlide)
  resetAutoplay()
}

function previousSlide() {
  currentSlide--
  showSlide(currentSlide)
  resetAutoplay()
}

function goToSlide(n) {
  currentSlide = n
  showSlide(currentSlide)
  resetAutoplay()
}

// Added autoplay functions
function startAutoplay() {
  autoplayInterval = setInterval(() => {
    currentSlide++
    showSlide(currentSlide)
  }, 5000) // Change slide every 5 seconds
}

function resetAutoplay() {
  clearInterval(autoplayInterval)
  startAutoplay()
}

// Keyboard navigation
document.addEventListener("keydown", (e) => {
  if (e.key === "ArrowRight") nextSlide()
  if (e.key === "ArrowLeft") previousSlide()
})

function filterClass(className) {
  alert(`Filtering by class: ${className}\n(Feature coming soon!)`)
}

// Initialize carousel and start autoplay
document.addEventListener("DOMContentLoaded", () => {
  showSlide(currentSlide)
  startAutoplay()
})
