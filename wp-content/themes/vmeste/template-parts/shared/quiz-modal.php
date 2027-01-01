<?php
$quiz = theme_quiz_data();
if (array_key_exists('show', $quiz) && empty($quiz['show'])) {
	return;
}

$questions = is_array($quiz['questions'] ?? null) ? $quiz['questions'] : [];
$question_count = count($questions);
if (!$question_count) {
	return;
}

$result_image = theme_img_url($quiz['result_image'] ?? null);
$form_image = theme_img_url($quiz['form_image'] ?? null);
$first_image = theme_img_url($questions[0]['image'] ?? null);
$privacy = $quiz['privacy_label'] ?? '';
$ads = $quiz['ads_label'] ?? '';
$success_url = theme_text($quiz['success_url'] ?? '', home_url('/'));

$quiz_plain = static function ($value): string {
	$value = is_string($value) ? $value : '';
	$value = str_replace(['<br />', '<br/>', '<br>'], "\n", $value);
	return nl2br(esc_html($value));
};
?>

<div id="quiz-modal" style="display: none;">
	<div class="quiz-modal">
		<button class="quiz-modal__close" type="button" data-fancybox-close aria-label="Закрыть">
			<svg>
				<use href="<?= esc_url(theme_asset('img/svg-sprite/sprite.svg')) ?>#close"></use>
			</svg>
		</button>

		<form class="quiz-modal__form quiz-form" novalidate>
			<input type="hidden" name="form_type" value="quiz">

			<div class="quiz-modal__main">
				<?php foreach ($questions as $index => $question) :
					$step = $index + 1;
					$type = $question['type'] ?? 'single';
					$name = theme_quiz_field_name($index);
					$options = is_array($question['options'] ?? null) ? $question['options'] : [];
					$image = theme_img_url($question['image'] ?? null);
					$input_name = $type === 'multiple' ? $name . '[]' : $name;
					$input_type = $type === 'multiple' ? 'checkbox' : 'radio';
					?>
					<div class="quiz-modal__step<?= $index === 0 ? ' is-active' : '' ?>" data-step="<?= (int) $step ?>" data-kind="question" data-type="<?= esc_attr($type) ?>" data-image="<?= esc_url($image) ?>">
						<h2 class="quiz-modal__title"><?= $quiz_plain($question['title'] ?? '') ?></h2>
						<?php if (!empty($question['hint'])) : ?>
							<p class="quiz-modal__hint"><?= $quiz_plain($question['hint']) ?></p>
						<?php endif; ?>

						<?php if ($type === 'cards') : ?>
							<div class="quiz-modal__cards">
								<?php foreach ($options as $option) :
									$opt_image = theme_quiz_option_image($option);
									?>
									<label class="quiz-modal__card">
										<?php if ($opt_image) : ?>
											<img class="quiz-modal__card-image" src="<?= esc_url($opt_image) ?>" alt="">
										<?php endif; ?>
										<span class="quiz-modal__choice">
											<input class="quiz-modal__input" type="radio" name="<?= esc_attr($input_name) ?>" value="<?= esc_attr($option['text'] ?? '') ?>">
											<span class="quiz-modal__mark" aria-hidden="true"></span>
											<span class="quiz-modal__choice-text"><?= esc_html($option['text'] ?? '') ?></span>
										</span>
									</label>
								<?php endforeach; ?>
							</div>
						<?php elseif ($type === 'multiple') : ?>
							<div class="quiz-modal__checks">
								<?php foreach ($options as $option) : ?>
									<label class="quiz-modal__check">
										<input class="quiz-modal__input" type="checkbox" name="<?= esc_attr($input_name) ?>" value="<?= esc_attr($option['text'] ?? '') ?>">
										<span class="quiz-modal__box" aria-hidden="true"></span>
										<span class="quiz-modal__check-text"><?= esc_html($option['text'] ?? '') ?></span>
									</label>
								<?php endforeach; ?>
							</div>
						<?php else : ?>
							<div class="quiz-modal__pills">
								<?php foreach ($options as $option) : ?>
									<label class="quiz-modal__pill">
										<input class="quiz-modal__input" type="radio" name="<?= esc_attr($input_name) ?>" value="<?= esc_attr($option['text'] ?? '') ?>">
										<span class="quiz-modal__mark" aria-hidden="true"></span>
										<span class="quiz-modal__pill-text"><?= esc_html($option['text'] ?? '') ?></span>
									</label>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>

						<div class="quiz-modal__nav">
							<button class="quiz-modal__back" type="button"<?= $index === 0 ? ' disabled' : '' ?>>Назад</button>
							<span class="quiz-modal__progress"><?= esc_html(sprintf('%02d/%02d', $step, $question_count)) ?></span>
							<button class="btn btn--primary quiz-modal__next" type="button">Далее</button>
						</div>
					</div>
				<?php endforeach; ?>

				<div class="quiz-modal__step quiz-modal__step--result" data-step="<?= (int) ($question_count + 1) ?>" data-kind="result" data-image="<?= esc_url($result_image) ?>">
					<h2 class="quiz-modal__result-title"><?= $quiz_plain($quiz['result_title'] ?? '') ?></h2>
					<p class="quiz-modal__result-text"><?= $quiz_plain($quiz['result_text'] ?? '') ?></p>
					<div class="quiz-modal__tags" data-quiz-tags></div>
					<div class="quiz-modal__nav quiz-modal__nav--result">
						<button class="quiz-modal__back" type="button">Назад</button>
						<button class="btn btn--primary quiz-modal__next quiz-modal__result-btn" type="button"><?= esc_html($quiz['result_button'] ?? '') ?></button>
					</div>
				</div>

				<div class="quiz-modal__step quiz-modal__step--form" data-step="<?= (int) ($question_count + 2) ?>" data-kind="form" data-image="<?= esc_url($form_image) ?>">
					<h2 class="quiz-modal__title"><?= $quiz_plain($quiz['form_title'] ?? '') ?></h2>
					<p class="quiz-modal__form-text"><?= $quiz_plain($quiz['form_text'] ?? '') ?></p>
					<div class="quiz-modal__fields">
						<input class="request__input input required" type="text" name="name" placeholder="<?= esc_attr($quiz['name_placeholder'] ?? '') ?>" autocomplete="name">
						<div class="request__phone">
							<img class="request__flag" src="<?= esc_url(theme_asset('img/svg/ru.svg')) ?>" alt="">
							<input class="request__input input required" type="tel" name="phone" placeholder="<?= esc_attr($quiz['phone_placeholder'] ?? '') ?>" autocomplete="tel">
						</div>
						<div class="request__checks">
							<div class="field checkbox-field">
								<div class="checkbox-field__box">
									<input type="checkbox" class="checkbox-field__input required" name="privacy">
								</div>
								<div class="checkbox-field__label"><?= $privacy ?></div>
							</div>
							<div class="field checkbox-field">
								<div class="checkbox-field__box">
									<input type="checkbox" class="checkbox-field__input required" name="ads">
								</div>
								<div class="checkbox-field__label"><?= $ads ?></div>
							</div>
						</div>
					</div>
					<div class="quiz-modal__nav quiz-modal__nav--form">
						<button class="quiz-modal__back" type="button">Назад</button>
						<button class="btn btn--primary quiz-modal__submit send-form" type="button"><?= esc_html($quiz['form_submit'] ?? '') ?></button>
					</div>
				</div>
			</div>
		</form>

		<div class="quiz-modal__media">
			<img class="quiz-modal__image" src="<?= esc_url($first_image) ?>" alt="">
		</div>
	</div>
</div>

<div id="quiz-success-modal" style="display: none;">
	<div class="quiz-success">
		<button class="quiz-modal__close" type="button" data-fancybox-close aria-label="Закрыть">
			<svg>
				<use href="<?= esc_url(theme_asset('img/svg-sprite/sprite.svg')) ?>#close"></use>
			</svg>
		</button>
		<div class="quiz-success__logo"><?= esc_html($quiz['success_logo'] ?? '') ?></div>
		<h2 class="quiz-success__title"><?= $quiz_plain($quiz['success_title'] ?? '') ?></h2>
		<p class="quiz-success__text"><?= $quiz['success_text'] ?? '' ?></p>
		<a class="btn btn--primary quiz-success__btn" href="<?= esc_url($success_url) ?>"><?= esc_html($quiz['success_button'] ?? '') ?></a>
	</div>
</div>
