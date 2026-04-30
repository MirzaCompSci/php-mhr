<?php

namespace App\Services;

use SimpleXMLElement;

class SiteContentParser
{
    public function parse(string $xmlPath): array
    {
        $xml = simplexml_load_file($xmlPath);

        if ($xml === false) {
            throw new \RuntimeException('Failed to parse site content XML.');
        }

        return $this->normalizeSiteContent($this->parseXml($xml));
    }

    private function attr(SimpleXMLElement $node, string $name): string
    {
        return trim((string) ($node->attributes()->{$name} ?? ''));
    }

    private function text(SimpleXMLElement $node, string $tagName): string
    {
        return trim((string) ($node->{$tagName} ?? ''));
    }

    private function getLinks(SimpleXMLElement $node): array
    {
        $links = [];
        foreach ($node->link ?? [] as $link) {
            $links[] = [
                'href'  => $this->attr($link, 'href'),
                'label' => $this->attr($link, 'label'),
            ];
        }
        return $links;
    }

    private function getParagraphs(SimpleXMLElement $node): array
    {
        $paragraphs = [];
        foreach ($node->paragraph ?? [] as $p) {
            $paragraphs[] = trim((string) $p);
        }
        return $paragraphs;
    }

    private function parseImpactPanels(SimpleXMLElement $node): array
    {
        $panels = [];
        foreach ($node->panel ?? [] as $panel) {
            $value = $this->attr($panel, 'value');
            $panels[] = [
                'title'       => $this->attr($panel, 'title'),
                'value'       => $value !== '' ? (int) $value : null,
                'description' => $this->attr($panel, 'description'),
                'cta'         => $this->attr($panel, 'cta'),
                'href'        => $this->attr($panel, 'href'),
                'accent'      => $this->attr($panel, 'accent'),
            ];
        }
        return $panels;
    }

    private function parseSupportItems(SimpleXMLElement $parent): array
    {
        $items = [];
        foreach ($parent->supportItem ?? [] as $item) {
            $items[] = [
                'title'       => $this->attr($item, 'title'),
                'description' => $this->attr($item, 'description'),
                'icon'        => $this->attr($item, 'icon'),
            ];
        }
        return $items;
    }

    private function parseProjects(SimpleXMLElement $parent): array
    {
        $projects = [];
        foreach ($parent->project ?? [] as $project) {
            $projects[] = [
                'title'       => $this->attr($project, 'title'),
                'category'    => $this->attr($project, 'category'),
                'location'    => $this->attr($project, 'location'),
                'year'        => $this->attr($project, 'year'),
                'description' => $this->text($project, 'description'),
                'gradient'    => $this->attr($project, 'gradient'),
                'image'       => $this->attr($project, 'image'),
                'href'        => $this->attr($project, 'href'),
                'linkLabel'   => $this->attr($project, 'linkLabel'),
            ];
        }
        return $projects;
    }

    private function parseContactDetails(SimpleXMLElement $parent): array
    {
        $details = [];
        foreach ($parent->detail ?? [] as $detail) {
            $lines = [];
            foreach ($detail->line ?? [] as $line) {
                $lines[] = trim((string) $line);
            }
            $details[] = [
                'label' => $this->attr($detail, 'label'),
                'icon'  => $this->attr($detail, 'icon'),
                'lines' => $lines,
                'value' => $this->attr($detail, 'value'),
            ];
        }
        return $details;
    }

    private function parseContactForm(SimpleXMLElement $node): array
    {
        return [
            'namePlaceholder'    => $this->attr($node, 'namePlaceholder'),
            'emailPlaceholder'   => $this->attr($node, 'emailPlaceholder'),
            'messagePlaceholder' => $this->attr($node, 'messagePlaceholder'),
            'submitLabel'        => $this->attr($node, 'submitLabel'),
        ];
    }

    private function parsePageSection(SimpleXMLElement $section): array
    {
        $bgImages = [];
        foreach ($section->backgroundImages->image ?? [] as $img) {
            $bgImages[] = $this->attr($img, 'key');
        }

        $items = [];
        foreach ($section->item ?? [] as $item) {
            $items[] = [
                'eyebrow'     => $this->attr($item, 'eyebrow'),
                'title'       => $this->attr($item, 'title'),
                'description' => $this->attr($item, 'description'),
                'href'        => $this->attr($item, 'href'),
                'linkLabel'   => $this->attr($item, 'linkLabel'),
            ];
        }

        $questions = [];
        foreach ($section->question ?? [] as $q) {
            $questions[] = [
                'question' => $this->attr($q, 'title') ?: $this->text($q, 'title'),
                'answer'   => $this->text($q, 'answer') ?: trim((string) $q),
            ];
        }

        $paragraphs = [];
        foreach ($section->paragraph ?? [] as $p) {
            $paragraphs[] = trim((string) $p);
        }

        return [
            'type'             => $this->attr($section, 'type'),
            'id'               => $this->attr($section, 'id'),
            'eyebrow'          => $this->attr($section, 'eyebrow'),
            'headline'         => $this->text($section, 'headline'),
            'subheadline'      => $this->text($section, 'subheadline'),
            'title'            => $this->attr($section, 'title'),
            'subtitle'         => $this->attr($section, 'subtitle'),
            'description'      => $this->attr($section, 'description'),
            'image'            => $this->attr($section, 'image'),
            'theme'            => $this->attr($section, 'theme'),
            'alignment'        => $this->attr($section, 'alignment'),
            'buttonLabel'      => $this->attr($section, 'buttonLabel'),
            'buttonHref'       => $this->attr($section, 'buttonHref'),
            'paragraphs'       => $paragraphs,
            'backgroundImages' => $bgImages,
            'impactPanels'     => $this->parseImpactPanels($section->impactPanels ?? new SimpleXMLElement('<x/>')),
            'supportItems'     => $this->parseSupportItems($section->supportItems ?? new SimpleXMLElement('<x/>')),
            'projects'         => $this->parseProjects($section->projects ?? new SimpleXMLElement('<x/>')),
            'details'          => $this->parseContactDetails($section->details ?? new SimpleXMLElement('<x/>')),
            'form'             => isset($section->form) ? $this->parseContactForm($section->form) : [],
            'items'            => $items,
            'questions'        => $questions,
        ];
    }

    private function parseXml(SimpleXMLElement $root): array
    {
        $nav = $root->navigation;
        $navLinks = $this->getLinks($nav->links);

        $donateLink = [
            'href'  => $this->attr($nav->donateLink, 'href'),
            'label' => $this->attr($nav->donateLink, 'label'),
        ];

        $hero = $root->hero;
        $bgImages = [];
        foreach ($hero->backgroundImages->image ?? [] as $img) {
            $bgImages[] = $this->attr($img, 'key');
        }
        $supportItemsHero = [];
        foreach ($hero->supportItems->item ?? [] as $item) {
            $supportItemsHero[] = [
                'title'       => $this->attr($item, 'title'),
                'description' => $this->attr($item, 'description'),
                'icon'        => $this->attr($item, 'icon'),
            ];
        }

        $projectsNode = $root->projectsSection;
        $contactNode  = $root->contact;
        $footerNode   = $root->footer;

        $pages = [];
        foreach ($root->pages->page ?? [] as $page) {
            $sections = [];
            foreach ($page->sections->section ?? [] as $section) {
                $sections[] = $this->parsePageSection($section);
            }
            $pages[] = [
                'path'        => $this->attr($page, 'path'),
                'navLabel'    => $this->attr($page, 'navLabel'),
                'title'       => $this->attr($page, 'title'),
                'description' => $this->attr($page, 'description'),
                'sections'    => $sections,
            ];
        }

        $footerSections = [];
        foreach ($footerNode->sections->section ?? [] as $section) {
            $footerSections[] = [
                'title' => $this->attr($section, 'title'),
                'links' => $this->getLinks($section),
            ];
        }

        return [
            'navigation' => [
                'brandName'  => $this->attr($nav, 'brandName'),
                'links'      => $navLinks,
                'donateLink' => $donateLink,
            ],
            'hero' => [
                'headline'        => $this->text($hero, 'headline'),
                'subheadline'     => $this->text($hero, 'subheadline'),
                'backgroundImages'=> $bgImages,
                'impactPanels'    => $this->parseImpactPanels($hero->impactPanels ?? new SimpleXMLElement('<x/>')),
                'supportItems'    => $supportItemsHero,
            ],
            'about' => [
                'title'      => $this->text($root->about, 'title'),
                'subtitle'   => $this->text($root->about, 'subtitle'),
                'paragraphs' => $this->getParagraphs($root->about->paragraphs ?? new SimpleXMLElement('<x/>')),
            ],
            'projectsSection' => [
                'title'       => $this->text($projectsNode, 'title'),
                'description' => $this->text($projectsNode, 'description'),
                'projects'    => $this->parseProjects($projectsNode->projects ?? new SimpleXMLElement('<x/>')),
            ],
            'contact' => [
                'title'    => $this->text($contactNode, 'title'),
                'subtitle' => $this->text($contactNode, 'subtitle'),
                'details'  => $this->parseContactDetails($contactNode->details ?? new SimpleXMLElement('<x/>')),
                'form'     => isset($contactNode->form) ? $this->parseContactForm($contactNode->form) : [],
            ],
            'footer' => [
                'quickLinksTitle' => $this->text($footerNode, 'quickLinksTitle'),
                'quickLinks'      => $this->getLinks($footerNode->quickLinks),
                'sections'        => $footerSections,
                'copyright'       => $this->text($footerNode, 'copyright'),
            ],
            'pages' => $pages,
        ];
    }

    private function normalizeSiteContent(array $content): array
    {
        $pages = $content['pages'] ?? [];
        $hasHome = false;
        foreach ($pages as $page) {
            if ($page['path'] === '/') {
                $hasHome = true;
                break;
            }
        }

        if (!$hasHome) {
            $homePage = [
                'path'        => '/',
                'navLabel'    => 'Home',
                'title'       => $content['hero']['headline'] ?? 'Home',
                'description' => $content['hero']['subheadline'] ?? '',
                'sections'    => [
                    array_merge(['type' => 'homeHero', 'id' => 'home'], $content['hero']),
                    array_merge(['type' => 'aboutBlock', 'id' => 'about'], $content['about']),
                    array_merge(['type' => 'projectsCarousel', 'id' => 'projects'], $content['projectsSection']),
                    array_merge(['type' => 'contactSection', 'id' => 'contact'], $content['contact']),
                ],
            ];
            array_unshift($pages, $homePage);
        }

        $navLinks = $content['navigation']['links'] ?? [];
        $navHrefs = array_column($navLinks, 'href');
        foreach ($pages as $page) {
            if (!empty($page['navLabel']) && !in_array($page['path'], $navHrefs, true)) {
                $navLinks[] = ['href' => $page['path'], 'label' => $page['navLabel']];
                $navHrefs[] = $page['path'];
            }
        }

        return array_merge($content, [
            'navigation' => array_merge($content['navigation'], ['links' => $navLinks]),
            'pages'      => $pages,
        ]);
    }
}
