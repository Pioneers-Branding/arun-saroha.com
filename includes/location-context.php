<?php
/**
 * Shared context helpers for location-specific consultation messaging.
 */
if (!function_exists('getLocationConsultContext')) {
    function getLocationConsultContext($area, $state) {
        $cleanArea = isset($area) && trim((string)$area) !== '' ? trim((string)$area) : 'India';
        $cleanState = isset($state) && trim((string)$state) !== '' ? trim((string)$state) : 'India';
        $safeArea = htmlspecialchars($cleanArea, ENT_QUOTES, 'UTF-8');
        $safeState = htmlspecialchars($cleanState, ENT_QUOTES, 'UTF-8');

        $ncrAreas = ['gurgaon', 'gurugram', 'dwarka', 'delhi', 'new delhi', 'ncr', 'delhi ncr'];
        $isNcr = (strtolower($cleanState) === 'delhi') || in_array(strtolower($cleanArea), $ncrAreas, true);
        $isIndia = (strtolower($cleanArea) === 'india');

        $locationLabel = ($cleanState !== '' && strtolower($cleanState) !== strtolower($cleanArea) && strtolower($cleanState) !== 'india')
            ? $cleanArea . ', ' . $cleanState
            : $cleanArea;

        return [
            'area' => $cleanArea,
            'state' => $cleanState,
            'safeArea' => $safeArea,
            'safeState' => $safeState,
            'safeLocationLabel' => htmlspecialchars($locationLabel, ENT_QUOTES, 'UTF-8'),
            'isNcr' => $isNcr,
            'isIndia' => $isIndia,
        ];
    }
}
?>
