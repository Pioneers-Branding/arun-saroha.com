<?php
/**
 * Shared Treatment / Condition Directory Map
 * Maps URL root directory slugs to human-readable clinical specialty names.
 */

if (!function_exists('getTreatmentMap')) {
    function getTreatmentMap() {
        return [
            "atlanto-axial-dislocations" => "AAD Surgery",
            "back-pain-treatment" => "Back Pain Treatment",
            "blood-clot" => "Blood Clot Surgery",
            "brachial-plexus" => "Brachial Plexus Surgery",
            "brain-aneurysm" => "Brain Aneurysm Surgery",
            "brain-surgery" => "Brain Surgery",
            "brain-tumor" => "Brain Tumor Surgery",
            "cervical-spine-surgery" => "Cervical Spine Surgery",
            "cervical-spondylosis" => "Cervical Spondylosis Treatment",
            "degenerative-disc" => "Degenerative Disc Treatment",
            "disc-replacement" => "Disc Replacement Surgery",
            "endoscopic-spine-tumor" => "Endoscopic Spine Tumor Surgery",
            "headache" => "Headache & Migraine Treatment",
            "herniated-disc" => "Herniated Disc Treatment",
            "hydrocephalus" => "Hydrocephalus Treatment",
            "microvascular-decompression" => "MVD Surgery",
            "nerve-graft" => "Nerve Graft Surgery",
            "neurosurgeon" => "Neurosurgeon",
            "scoliosis" => "Scoliosis Surgery",
            "spinal-stenosis" => "Spinal Stenosis Treatment",
            "spinal-tuberculosis" => "Spinal Tuberculosis Treatment"
        ];
    }
}

if (!function_exists('getActiveTreatmentFromRequest')) {
    function getActiveTreatmentFromRequest() {
        $treatmentMap = getTreatmentMap();
        $requestUri = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '/';
        $path = parse_url($requestUri, PHP_URL_PATH);
        $uriParts = $path ? array_values(array_filter(explode('/', trim($path, '/')))) : [];

        $activeSlug = "neurosurgeon";
        $activeName = "Neurosurgeon";
        if (!empty($uriParts[0]) && array_key_exists($uriParts[0], $treatmentMap)) {
            $activeSlug = $uriParts[0];
            $activeName = $treatmentMap[$activeSlug];
        }

        return [
            'slug' => $activeSlug,
            'name' => $activeName,
            'parts' => $uriParts,
            'map' => $treatmentMap,
        ];
    }
}
?>
