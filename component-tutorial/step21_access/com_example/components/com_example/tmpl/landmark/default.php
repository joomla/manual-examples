<?php
\defined('_JEXEC') or die;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;

$zoom = $this->data->mergedParams->get('zoom');
$zoom = $zoom ?? 10;  // we shouldn't really need this!

$this->document->getWebAssetManager()->usePreset("com_example.map");

// Prepare the location data for sending to the JavaScript code - assume location of [0,0] means it's not set
$lat = floatval($this->data->latitude);
$long = floatval($this->data->longitude);
$locationDefined = ($this->data->latitude !== 0.0 || $this->data->longitude !== 0.0);

// Pass the language constant and location data down to JS
Text::script('COM_EXAMPLE_LANDMARK_LOCATION_NOT_DEFINED');
$mapParams = ['landmark' => $this->data->title, 'latitude' => $lat, 'longitude' => $long, 'locationDefined' => $locationDefined, 'zoom' => $zoom];
$this->document->addScriptOptions('com_example.mapParams', $mapParams);
?>
<h4><?php echo $this->escape($this->data->title);?></h4>
<p><?php echo Text::_('COM_EXAMPLE_LANDMARK_REFERENCE_LABEL') . $this->escape($this->data->reference);?></p>
<?php 
    $picture = json_decode($this->data->picture);
    if ($picture) {
        $src = $picture->imagefile ?? "";
        if (strlen($src) > 0) {
            $clean = HTMLHelper::_('cleanImageURL', $src);
            $altText = $picture->alt_text ? $this->escape($picture->alt_text) : "";
            echo "<img src=\"{$clean->url}\" alt='{$altText}'>";
        }
    }
?>
<p><?php echo $this->data->description;?></p>
<div id="map"></div>
<button type="button" id="search-map" class="btn btn-primary">
    <span class="icon-search" aria-hidden="true"></span><?php echo Text::_('COM_EXAMPLE_LANDMARK_MAP_SEARCH');?>
</button>
<?php echo HTMLHelper::_('form.token'); ?>