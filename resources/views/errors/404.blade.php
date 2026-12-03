@extends('layouts.app', [
    'key' => '404',
    'page' => [
        'title' => 'Page not found | RAD Best Trading',
        'description' => 'The page you are looking for could not be found.',
        'canonical' => '',
        'body' => 'notfound',
        'main_class' => 'moved',
        'wa_text' => 'Hello RAD Best, I have an enquiry.',
        'mail_subject' => 'Enquiry from the website',
    ],
])

@section('content')
      <div>
        <p class="eyebrow">Error 404</p>
        <h1 class="h2">We could not find that page</h1>
        <a class="btn btn--primary" href="{{ route('home') }}">Back to the home page</a>
      </div>
@endsection
