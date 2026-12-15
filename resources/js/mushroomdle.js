const guessInput = document.getElementById('mushroom-guess');
const suggestionList = document.getElementById('mushroom-suggestions');
const suggestionOptions = Array.from(suggestionList.querySelectorAll('[role="option"]'));
const noSuggestions = suggestionList.querySelector('.suggestions-empty');
let activeOptionIndex = -1;

function closeSuggestions() {
    suggestionList.hidden = true;
    suggestionList.classList.remove('opens-up');
    guessInput.setAttribute('aria-expanded', 'false');
    guessInput.removeAttribute('aria-activedescendant');
    activeOptionIndex = -1;
    suggestionOptions.forEach((option) => option.setAttribute('aria-selected', 'false'));
}

function positionSuggestions() {
    if (suggestionList.hidden) {
        return;
    }

    const inputBounds = guessInput.getBoundingClientRect();
    const maxHeight = Math.min(320, window.innerHeight * 0.42);
    const spaceBelow = window.innerHeight - inputBounds.bottom - 12;
    const spaceAbove = inputBounds.top - 12;
    const openAbove = spaceBelow < Math.min(maxHeight, 180) && spaceAbove > spaceBelow;
    const availableSpace = openAbove ? spaceAbove : spaceBelow;

    suggestionList.style.maxHeight = `${Math.max(60, Math.min(maxHeight, availableSpace))}px`;
    suggestionList.classList.toggle('opens-up', openAbove);
}

function updateSuggestions() {
    const query = guessInput.value.trim().toLocaleLowerCase();
    let visibleCount = 0;

    suggestionOptions.forEach((option) => {
        const matches = option.dataset.search.includes(query);
        option.hidden = !matches;
        option.setAttribute('aria-selected', 'false');
        visibleCount += matches ? 1 : 0;
    });

    noSuggestions.hidden = visibleCount > 0;
    suggestionList.hidden = false;
    guessInput.setAttribute('aria-expanded', 'true');
    guessInput.removeAttribute('aria-activedescendant');
    activeOptionIndex = -1;
    positionSuggestions();
}

function selectSuggestion(option) {
    guessInput.value = option.dataset.value;
    closeSuggestions();
    guessInput.focus();
}

function moveActiveOption(direction) {
    const visibleOptions = suggestionOptions.filter((option) => !option.hidden);
    if (visibleOptions.length === 0) {
        return;
    }

    activeOptionIndex = Math.max(0, Math.min(
        visibleOptions.length - 1,
        activeOptionIndex + direction
    ));

    const activeOption = visibleOptions[activeOptionIndex];
    suggestionOptions.forEach((option) => option.setAttribute('aria-selected', 'false'));
    activeOption.setAttribute('aria-selected', 'true');
    guessInput.setAttribute('aria-activedescendant', activeOption.id);
    activeOption.scrollIntoView({ block: 'nearest' });
}

guessInput.addEventListener('focus', updateSuggestions);
guessInput.addEventListener('input', updateSuggestions);
guessInput.addEventListener('keydown', (event) => {
    if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
        event.preventDefault();
        if (suggestionList.hidden) {
            updateSuggestions();
        }
        moveActiveOption(event.key === 'ArrowDown' ? 1 : -1);
    } else if (event.key === 'Enter' && activeOptionIndex >= 0) {
        const visibleOptions = suggestionOptions.filter((option) => !option.hidden);
        if (visibleOptions[activeOptionIndex]) {
            event.preventDefault();
            selectSuggestion(visibleOptions[activeOptionIndex]);
        }
    } else if (event.key === 'Escape') {
        closeSuggestions();
    }
});

suggestionList.addEventListener('click', (event) => {
    const option = event.target.closest('[role="option"]');
    if (option) {
        selectSuggestion(option);
    }
});

document.addEventListener('pointerdown', (event) => {
    if (!event.target.closest('.guess-control')) {
        closeSuggestions();
    }
});

guessInput.addEventListener('blur', () => {
    window.setTimeout(() => {
        if (!suggestionList.matches(':hover')) {
            closeSuggestions();
        }
    }, 120);
});

window.addEventListener('resize', positionSuggestions);
window.addEventListener('scroll', positionSuggestions, true);
    
