<?php

/** Ключи полей формы по порядку вопросов в ACF (1–5). */
const THEME_QUIZ_QUESTION_KEYS = [
    'looking_for',
    'age',
    'partner_age',
    'locations',
    'requirements',
];

function theme_quiz_data(): array {
    $acf = get_field('quiz', theme_about_id());

    return is_array($acf) ? $acf : [];
}

function theme_quiz_option_image(array $option): string {
    return theme_img_url($option['image'] ?? null);
}

function theme_quiz_field_name(int $index): string {
    return THEME_QUIZ_QUESTION_KEYS[$index] ?? 'quiz_step_' . ($index + 1);
}