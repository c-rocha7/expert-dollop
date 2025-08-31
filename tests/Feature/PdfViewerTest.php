<?php

it('can access pdf viewer page', function () {
    $response = $this->get('/pdf');

    $response->assertSuccessful();
    $response->assertSee('PDF Viewer');
    $response->assertSee('Carregar PDF');
});

it('can access pdf viewer with filename parameter', function () {
    $response = $this->get('/pdf/example.pdf');

    $response->assertSuccessful();
    $response->assertSee('PDF Viewer');
    $response->assertSee('window.initialPdfPath');
});

it('pdf viewer page contains required elements', function () {
    $response = $this->get('/pdf');

    $response->assertSuccessful();
    $response->assertSee('id="pdf-viewer"', false);
    $response->assertSee('id="pdf-file"', false);
    $response->assertSee('accept=".pdf"', false);
});

it('pdf viewer loads webviewer assets', function () {
    $response = $this->get('/pdf');

    $response->assertSuccessful();
    // Verifica se o CSS do app está sendo carregado
    $response->assertSee('app-');
});test('example', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
});
