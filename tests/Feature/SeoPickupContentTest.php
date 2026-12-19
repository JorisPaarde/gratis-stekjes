<?php

declare(strict_types=1);

test('ophalen per stad helpt bezoeker een afspraak en vervoer regelen', function () {
    $this->get(route('gratis-planten.index'))
        ->assertOk()
        ->assertSee('Vraag of de pot erbij zit.')
        ->assertSee('een vrijwillige bijdrage')
        ->assertSee(route('aanbod'), false);

    $this->get(route('gratis-planten.show', ['stad' => 'utrecht']))
        ->assertOk()
        ->assertSee(route('organisaties.show', ['slug' => 'plantenhuis-utrecht']), false)
        ->assertSee('Vraag of je een pot of tas moet meenemen.')
        ->assertSee(route('gratis-planten.index'), false);
});

test('stekpoeder legt verschil met wilgenwater en stekgrond uit', function () {
    $this->get(route('stektips.artikel', ['slug' => 'stekpoeder']))
        ->assertOk()
        ->assertSee('geen poeder met een bekende dosering wortelhormoon')
        ->assertSee(route('stektips.artikel', ['slug' => 'wilgenwater']), false)
        ->assertSee(route('stektips.artikel', ['slug' => 'stekgrond-zelf-maken']), false);
});

test('bladstek verwijst naar de passende methode per soort', function () {
    $this->get(route('stektips.artikel', ['slug' => 'bladstek']))
        ->assertOk()
        ->assertSee(route('stektips.show', ['slug' => 'begonia']), false)
        ->assertSee(route('stektips.show', ['slug' => 'anthurium']), false)
        ->assertSee(route('stektips.show', ['slug' => 'monstera']), false)
        ->assertSee('stengelstuk met een knoop nodig');
});
