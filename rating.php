<?php

class YellowRating
{
	const VERSION = "0.1.0";
	public $yellow;

	public function onLoad($yellow)
	{
		$this->yellow = $yellow;
		$this->yellow->system->setDefault("ratingMax", "5");
		$this->yellow->system->setDefault("ratingTitle", "Rating: %value% / %max%");
		$this->yellow->system->setDefault("ratingIcon1", "&starf;");
		$this->yellow->system->setDefault("ratingIcon2", "&star;");
		$this->yellow->system->setDefault("ratingTemplateIcon1", 'none');
		$this->yellow->system->setDefault("ratingTemplateIcon2", 'none');

	}
	public function onParseContentElement($page, $name, $text, $attributes, $type)
	{
		$output = null;
		if ($name == "rate" && ($type == "inline")) {

			list($rating, $icon1, $icon2) =  $this->yellow->toolbox->getTextArguments($text);

			if (is_string_empty($rating)) $rating = 0;
			if (is_string_empty($icon1)) $icon1 = $this->yellow->system->get('ratingIcon1');
			if (is_string_empty($icon2)) $icon2 = $this->yellow->system->get('ratingIcon2');

			if (str_contains($rating, '/')) {
				list($ratingPoints, $ratingMax) = explode('/', $rating);
			} else {
				$ratingPoints = $rating;
				$ratingMax = $this->yellow->system->get('ratingMax');
			}

			$ratingTemplateIcon1 = ($this->yellow->system->get('ratingTemplateIcon1') == 'none') ? $icon1 : $this->yellow->system->get('ratingTemplateIcon1');
			$ratingTemplateIcon2 = ($this->yellow->system->get('ratingTemplateIcon2') == 'none') ? $icon2 : $this->yellow->system->get('ratingTemplateIcon2');
			$ratingOpen = ($ratingMax - $ratingPoints) ;

			$ratingString =  str_repeat(str_replace('%icon%', $icon1, $ratingTemplateIcon1), abs((int)$ratingPoints));
			$ratingString .= str_repeat(str_replace('%icon%', $icon2, $ratingTemplateIcon2), abs((int)$ratingOpen));

			$titleString = str_replace(['%value%', '%max%'], [$ratingPoints, $ratingMax], $this->yellow->system->get('ratingTitle'));

			$output = '<span role="tooltip" aria-label="' . $titleString . '" title="' . $titleString . '" class="rating">' . $ratingString . '</span>';
		}

		return $output;
	}
}