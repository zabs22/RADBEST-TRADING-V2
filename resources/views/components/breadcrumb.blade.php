@props(['current'])
            <nav aria-label="Breadcrumb">
              <ol class="crumbs">
                <li><a href="{{ route('home') }}">Home</a></li>
                <li><a href="{{ route('home') }}#solutions">Business lines</a></li>
                <li><span aria-current="page">{{ $current }}</span></li>
              </ol>
            </nav>
