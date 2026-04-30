<?php

namespace App\Services;

use DOMDocument;
use DOMElement;

class SiteContentWriter
{
    private DOMDocument $dom;

    public function write(array $content, string $xmlPath): void
    {
        $this->dom = new DOMDocument('1.0', 'UTF-8');
        $this->dom->formatOutput = true;

        $root = $this->dom->createElement('siteContent');
        $this->dom->appendChild($root);

        $this->appendNavigation($root, $content['navigation'] ?? []);
        $this->appendHero($root, $content['hero'] ?? []);
        $this->appendAbout($root, $content['about'] ?? []);
        $this->appendProjectsSection($root, $content['projectsSection'] ?? []);
        $this->appendContact($root, $content['contact'] ?? []);
        $this->appendFooter($root, $content['footer'] ?? []);
        $this->appendPages($root, $content['pages'] ?? []);

        if ($this->dom->save($xmlPath) === false) {
            throw new \RuntimeException('Failed to write XML to ' . $xmlPath);
        }
    }

    // -------------------------------------------------------------------------
    // Helpers
    // -------------------------------------------------------------------------

    private function el(string $tag, array $attrs = []): DOMElement
    {
        $el = $this->dom->createElement($tag);
        foreach ($attrs as $key => $value) {
            if ($value !== '' && $value !== null) {
                $el->setAttribute($key, (string) $value);
            }
        }
        return $el;
    }

    private function textEl(string $tag, string $text): DOMElement
    {
        $el = $this->dom->createElement($tag);
        $el->appendChild($this->dom->createTextNode($text));
        return $el;
    }

    private function appendLinks(DOMElement $parent, array $links): void
    {
        foreach ($links as $link) {
            $parent->appendChild($this->el('link', [
                'href'  => $link['href']  ?? '',
                'label' => $link['label'] ?? '',
            ]));
        }
    }

    // -------------------------------------------------------------------------
    // Root sections
    // -------------------------------------------------------------------------

    private function appendNavigation(DOMElement $root, array $nav): void
    {
        $el = $this->el('navigation', ['brandName' => $nav['brandName'] ?? '']);

        $linksEl = $this->dom->createElement('links');
        $this->appendLinks($linksEl, $nav['links'] ?? []);
        $el->appendChild($linksEl);

        $donate = $nav['donateLink'] ?? [];
        $el->appendChild($this->el('donateLink', [
            'href'  => $donate['href']  ?? '',
            'label' => $donate['label'] ?? '',
        ]));

        $root->appendChild($el);
    }

    private function appendHero(DOMElement $root, array $hero): void
    {
        $el = $this->dom->createElement('hero');
        $el->appendChild($this->textEl('headline',    $hero['headline']    ?? ''));
        $el->appendChild($this->textEl('subheadline', $hero['subheadline'] ?? ''));

        $bgEl = $this->dom->createElement('backgroundImages');
        foreach ($hero['backgroundImages'] ?? [] as $key) {
            $bgEl->appendChild($this->el('image', ['key' => $key]));
        }
        $el->appendChild($bgEl);

        $panelsEl = $this->dom->createElement('impactPanels');
        foreach ($hero['impactPanels'] ?? [] as $panel) {
            $attrs = [
                'title'       => $panel['title']       ?? '',
                'description' => $panel['description'] ?? '',
                'cta'         => $panel['cta']         ?? '',
                'href'        => $panel['href']        ?? '',
                'accent'      => $panel['accent']      ?? '',
            ];
            if (!empty($panel['value'])) {
                $attrs['value'] = $panel['value'];
            }
            $panelsEl->appendChild($this->el('panel', $attrs));
        }
        $el->appendChild($panelsEl);

        $siEl = $this->dom->createElement('supportItems');
        foreach ($hero['supportItems'] ?? [] as $item) {
            $siEl->appendChild($this->el('item', [
                'title'       => $item['title']       ?? '',
                'description' => $item['description'] ?? '',
                'icon'        => $item['icon']        ?? '',
            ]));
        }
        $el->appendChild($siEl);

        $root->appendChild($el);
    }

    private function appendAbout(DOMElement $root, array $about): void
    {
        $el = $this->dom->createElement('about');
        $el->appendChild($this->textEl('title',    $about['title']    ?? ''));
        $el->appendChild($this->textEl('subtitle', $about['subtitle'] ?? ''));

        $parasEl = $this->dom->createElement('paragraphs');
        foreach ($about['paragraphs'] ?? [] as $p) {
            $parasEl->appendChild($this->textEl('paragraph', $p));
        }
        $el->appendChild($parasEl);
        $root->appendChild($el);
    }

    private function appendProjectsSection(DOMElement $root, array $ps): void
    {
        $el = $this->dom->createElement('projectsSection');
        $el->appendChild($this->textEl('title',       $ps['title']       ?? ''));
        $el->appendChild($this->textEl('description', $ps['description'] ?? ''));

        $projectsEl = $this->dom->createElement('projects');
        foreach ($ps['projects'] ?? [] as $project) {
            $pEl = $this->el('project', [
                'title'     => $project['title']     ?? '',
                'category'  => $project['category']  ?? '',
                'location'  => $project['location']  ?? '',
                'year'      => $project['year']      ?? '',
                'gradient'  => $project['gradient']  ?? '',
                'image'     => $project['image']     ?? '',
                'href'      => $project['href']      ?? '',
                'linkLabel' => $project['linkLabel'] ?? '',
            ]);
            $pEl->appendChild($this->textEl('description', $project['description'] ?? ''));
            $projectsEl->appendChild($pEl);
        }
        $el->appendChild($projectsEl);
        $root->appendChild($el);
    }

    private function appendContact(DOMElement $root, array $contact): void
    {
        $el = $this->dom->createElement('contact');
        $el->appendChild($this->textEl('title',    $contact['title']    ?? ''));
        $el->appendChild($this->textEl('subtitle', $contact['subtitle'] ?? ''));

        $detailsEl = $this->dom->createElement('details');
        foreach ($contact['details'] ?? [] as $detail) {
            $dEl = $this->el('detail', [
                'label' => $detail['label'] ?? '',
                'icon'  => $detail['icon']  ?? '',
            ]);
            if (!empty($detail['value'])) {
                $dEl->setAttribute('value', $detail['value']);
            }
            foreach ($detail['lines'] ?? [] as $line) {
                $dEl->appendChild($this->textEl('line', $line));
            }
            $detailsEl->appendChild($dEl);
        }
        $el->appendChild($detailsEl);

        $form = $contact['form'] ?? [];
        $el->appendChild($this->el('form', [
            'namePlaceholder'    => $form['namePlaceholder']    ?? '',
            'emailPlaceholder'   => $form['emailPlaceholder']   ?? '',
            'messagePlaceholder' => $form['messagePlaceholder'] ?? '',
            'submitLabel'        => $form['submitLabel']        ?? '',
        ]));

        $root->appendChild($el);
    }

    private function appendFooter(DOMElement $root, array $footer): void
    {
        $el = $this->dom->createElement('footer');
        $el->appendChild($this->textEl('quickLinksTitle', $footer['quickLinksTitle'] ?? ''));

        $qlEl = $this->dom->createElement('quickLinks');
        $this->appendLinks($qlEl, $footer['quickLinks'] ?? []);
        $el->appendChild($qlEl);

        $sectionsEl = $this->dom->createElement('sections');
        foreach ($footer['sections'] ?? [] as $section) {
            $sEl = $this->el('section', ['title' => $section['title'] ?? '']);
            $this->appendLinks($sEl, $section['links'] ?? []);
            $sectionsEl->appendChild($sEl);
        }
        $el->appendChild($sectionsEl);

        $el->appendChild($this->textEl('copyright', $footer['copyright'] ?? ''));
        $root->appendChild($el);
    }

    // -------------------------------------------------------------------------
    // Pages
    // -------------------------------------------------------------------------

    private function appendPages(DOMElement $root, array $pages): void
    {
        $pagesEl = $this->dom->createElement('pages');

        foreach ($pages as $page) {
            $pageEl = $this->el('page', [
                'path'        => $page['path']        ?? '',
                'navLabel'    => $page['navLabel']    ?? '',
                'title'       => $page['title']       ?? '',
                'description' => $page['description'] ?? '',
            ]);

            $sectionsEl = $this->dom->createElement('sections');
            foreach ($page['sections'] ?? [] as $section) {
                $sectionsEl->appendChild($this->buildSectionEl($section));
            }
            $pageEl->appendChild($sectionsEl);
            $pagesEl->appendChild($pageEl);
        }

        $root->appendChild($pagesEl);
    }

    private function buildSectionEl(array $s): DOMElement
    {
        $attrs = ['type' => $s['type'] ?? '', 'id' => $s['id'] ?? ''];
        foreach (['eyebrow','title','subtitle','description','image','theme','alignment','buttonLabel','buttonHref'] as $a) {
            if (!empty($s[$a])) {
                $attrs[$a] = $s[$a];
            }
        }
        $el = $this->el('section', $attrs);

        // Text child elements
        if (!empty($s['headline'])) {
            $el->appendChild($this->textEl('headline', $s['headline']));
        }
        if (!empty($s['subheadline'])) {
            $el->appendChild($this->textEl('subheadline', $s['subheadline']));
        }

        // Paragraphs
        foreach ($s['paragraphs'] ?? [] as $p) {
            if ($p !== '') {
                $el->appendChild($this->textEl('paragraph', $p));
            }
        }

        // Background images
        if (!empty($s['backgroundImages'])) {
            $bgEl = $this->dom->createElement('backgroundImages');
            foreach ($s['backgroundImages'] as $key) {
                $bgEl->appendChild($this->el('image', ['key' => $key]));
            }
            $el->appendChild($bgEl);
        }

        // Impact panels
        if (!empty($s['impactPanels'])) {
            $panelsEl = $this->dom->createElement('impactPanels');
            foreach ($s['impactPanels'] as $panel) {
                $attrs = [
                    'title' => $panel['title'] ?? '', 'description' => $panel['description'] ?? '',
                    'cta'   => $panel['cta']   ?? '', 'href'        => $panel['href']        ?? '',
                    'accent'=> $panel['accent'] ?? '',
                ];
                if (!empty($panel['value'])) $attrs['value'] = $panel['value'];
                $panelsEl->appendChild($this->el('panel', $attrs));
            }
            $el->appendChild($panelsEl);
        }

        // Support items
        if (!empty($s['supportItems'])) {
            $siEl = $this->dom->createElement('supportItems');
            foreach ($s['supportItems'] as $item) {
                $siEl->appendChild($this->el('supportItem', [
                    'title'       => $item['title']       ?? '',
                    'description' => $item['description'] ?? '',
                    'icon'        => $item['icon']        ?? '',
                ]));
            }
            $el->appendChild($siEl);
        }

        // Projects
        if (!empty($s['projects'])) {
            $projectsEl = $this->dom->createElement('projects');
            foreach ($s['projects'] as $project) {
                $pEl = $this->el('project', [
                    'title'    => $project['title']    ?? '', 'category'  => $project['category']  ?? '',
                    'location' => $project['location'] ?? '', 'year'      => $project['year']      ?? '',
                    'gradient' => $project['gradient'] ?? '', 'image'     => $project['image']     ?? '',
                    'href'     => $project['href']     ?? '', 'linkLabel' => $project['linkLabel'] ?? '',
                ]);
                $pEl->appendChild($this->textEl('description', $project['description'] ?? ''));
                $projectsEl->appendChild($pEl);
            }
            $el->appendChild($projectsEl);
        }

        // Contact details
        if (!empty($s['details'])) {
            $detailsEl = $this->dom->createElement('details');
            foreach ($s['details'] as $detail) {
                $dEl = $this->el('detail', ['label' => $detail['label'] ?? '', 'icon' => $detail['icon'] ?? '']);
                if (!empty($detail['value'])) $dEl->setAttribute('value', $detail['value']);
                foreach ($detail['lines'] ?? [] as $line) {
                    $dEl->appendChild($this->textEl('line', $line));
                }
                $detailsEl->appendChild($dEl);
            }
            $el->appendChild($detailsEl);
        }

        // Contact form
        if (!empty($s['form'])) {
            $form = $s['form'];
            $el->appendChild($this->el('form', [
                'namePlaceholder'    => $form['namePlaceholder']    ?? '',
                'emailPlaceholder'   => $form['emailPlaceholder']   ?? '',
                'messagePlaceholder' => $form['messagePlaceholder'] ?? '',
                'submitLabel'        => $form['submitLabel']        ?? '',
            ]));
        }

        // Card grid items
        foreach ($s['items'] ?? [] as $item) {
            $el->appendChild($this->el('item', [
                'eyebrow'   => $item['eyebrow']   ?? '', 'title'     => $item['title']     ?? '',
                'description'=> $item['description']?? '', 'href'      => $item['href']      ?? '',
                'linkLabel' => $item['linkLabel'] ?? '',
            ]));
        }

        // FAQ questions
        foreach ($s['questions'] ?? [] as $q) {
            $qEl = $this->el('question', ['title' => $q['question'] ?? '']);
            $qEl->appendChild($this->textEl('answer', $q['answer'] ?? ''));
            $el->appendChild($qEl);
        }

        return $el;
    }

    // -------------------------------------------------------------------------
    // Sync root sections from home page sections (called before write)
    // -------------------------------------------------------------------------

    public function syncRootFromHomePage(array &$content): void
    {
        foreach ($content['pages'] ?? [] as $page) {
            if (($page['path'] ?? '') !== '/') continue;
            foreach ($page['sections'] ?? [] as $s) {
                match ($s['type'] ?? '') {
                    'homeHero'         => $content['hero']            = $s,
                    'aboutBlock'       => $content['about']           = $s,
                    'projectsCarousel' => $content['projectsSection'] = $s,
                    'contactSection'   => $content['contact']         = $s,
                    default            => null,
                };
            }
            break;
        }
    }
}
