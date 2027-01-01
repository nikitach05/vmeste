import { Fancybox } from "@fancyapps/ui";

function getQuizRoot() {
    return document.querySelector('#quiz-modal .quiz-modal');
}

function getSteps(root) {
    return [...root.querySelectorAll('.quiz-modal__step')];
}

function getActiveStep(root) {
    return root.querySelector('.quiz-modal__step.is-active');
}

function setImage(root, step) {
    const image = root.querySelector('.quiz-modal__image');
    const src = step?.dataset.image;
    if (image && src) {
        image.src = src;
    }
}

function escapeHtml(value) {
    return String(value)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
}

function fillTags(root) {
    const tags = root.querySelector('[data-quiz-tags]');
    if (!tags) {
        return;
    }

    const values = [];
    root.querySelectorAll('.quiz-modal__step[data-kind="question"] .quiz-modal__input:checked').forEach((input) => {
        if (input.value) {
            values.push(input.value);
        }
    });

    tags.innerHTML = values.map((value) => `<span class="quiz-modal__tag">${escapeHtml(value)}</span>`).join('');
}

function showStep(root, index) {
    const steps = getSteps(root);
    const nextIndex = Math.max(0, Math.min(index, steps.length - 1));

    steps.forEach((step, stepIndex) => {
        step.classList.toggle('is-active', stepIndex === nextIndex);
        step.classList.remove('is-invalid');
    });

    const current = steps[nextIndex];
    setImage(root, current);

    if (current?.dataset.kind === 'result') {
        fillTags(root);
    }
}

function currentIndex(root) {
    return getSteps(root).findIndex((step) => step.classList.contains('is-active'));
}

function isQuestionValid(step) {
    if (!step || step.dataset.kind !== 'question') {
        return true;
    }

    const inputs = [...step.querySelectorAll('.quiz-modal__input')];
    if (!inputs.length) {
        return true;
    }

    return inputs.some((input) => input.checked);
}

function resetQuiz(root) {
    const form = root.querySelector('.quiz-form');
    form?.reset();
    form?.querySelectorAll('.checkbox-field__box').forEach((box) => {
        box.classList.remove('active', 'error');
    });
    form?.querySelectorAll('.error').forEach((field) => field.classList.remove('error'));
    showStep(root, 0);
}

export function initQuiz() {
    const root = getQuizRoot();
    if (!root) {
        return;
    }

    const open = (event) => {
        event.preventDefault();
        if (document.querySelector('.fancybox__container.is-quiz-modal')) {
            return;
        }
        showStep(root, currentIndex(root) < 0 ? 0 : currentIndex(root));
        Fancybox.show(
            [
                {
                    src: '#quiz-modal',
                    type: 'inline',
                },
            ],
            {
                mainClass: 'is-quiz-modal',
                hideScrollbar: false,
                backdropClick: 'close',
                closeButton: false,
                keyboard: {
                    Escape: 'close',
                },
            },
        );
    };

    const buttons = new Set([
        ...document.querySelectorAll('.about-main__buttons .btn.btn--primary'),
        ...document.querySelectorAll('.survey__btn'),
        ...document.querySelectorAll('[data-modal="quiz-modal"]'),
    ]);

    buttons.forEach((button) => {
        button.addEventListener('click', open);
    });

    root.addEventListener('click', (event) => {
        const next = event.target.closest('.quiz-modal__next');
        const back = event.target.closest('.quiz-modal__back');

        if (next) {
            const step = getActiveStep(root);
            if (!isQuestionValid(step)) {
                step.classList.add('is-invalid');
                return;
            }
            showStep(root, currentIndex(root) + 1);
        }

        if (back && !back.disabled) {
            showStep(root, currentIndex(root) - 1);
        }
    });

    root.addEventListener('change', (event) => {
        const step = event.target.closest('.quiz-modal__step');
        if (step && isQuestionValid(step)) {
            step.classList.remove('is-invalid');
        }
    });

    document.addEventListener('quiz:reset', () => resetQuiz(root));
}

export function showQuizSuccess() {
    Fancybox.close(true);
    Fancybox.show(
        [
            {
                src: '#quiz-success-modal',
                type: 'inline',
            },
        ],
        {
            mainClass: 'is-quiz-success-modal',
            hideScrollbar: false,
            backdropClick: 'close',
            closeButton: false,
            keyboard: {
                Escape: 'close',
            },
        },
    );
    document.dispatchEvent(new CustomEvent('quiz:reset'));
}
