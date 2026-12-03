<?php
/**
 * Shared WhatsApp Pre-Filled Consultation URL Helper
 * Produces 1-tap wa.me links tailored to patient location and clinical condition.
 */

if (!function_exists('getWhatsAppConsultUrl')) {
    function getWhatsAppConsultUrl($topic = '', $area = '') {
        $cleanArea = trim(strip_tags((string)$area));
        $cleanTopic = trim(strip_tags((string)$topic));

        $parts = ["Hello Dr. Arun Saroha's coordination team,"];
        if ($cleanArea !== '' && strtolower($cleanArea) !== 'india') {
            $parts[] = "I am from " . $cleanArea;
        }
        if ($cleanTopic !== '') {
            $parts[] = "looking for an Online Consultation / MRI report review regarding: " . $cleanTopic . ".";
        } else {
            $parts[] = "I would like to book an Online Consultation / share MRI reports for review (or visit Max Hospital Gurgaon / Dwarka).";
        }
        $msg = implode(' ', $parts);
        return 'https://wa.me/919818778811?text=' . rawurlencode($msg);
    }
}
?>
