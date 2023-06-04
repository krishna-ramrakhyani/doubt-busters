@extends('layouts.app')

@push('styles')
<link href="{{asset('vendor/fontawesome-free/css/all.min.css')}}" rel="stylesheet" type="text/css">
@endpush
@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-12">
                @include('layouts._alert-message')
                <div class="card">
                    <div class="card-header">
                        <h1>{{ $question->title }}</h1>
                    </div>
                    <div class="card-body">
                        {!! $question->body !!}
                    </div>
                    <div class="card-footer">
                        <div class="d-flex justify-content-between me-3">
                            <div class="d-flex">
                                <div>
                                    <a href="#" title="Up Vote" class="up-vote d-block text-center text-dark"><i class="fa fa-caret-up fa-3x"></i></a>
                                    <h4 class="vote-count text-muted text-center m-0">{{ $question->votes_count }}</h4>
                                    <a href="#" title="Down Vote" class="down-vote d-block text-center text-dark"><i class="fa fa-caret-down fa-3x"></i></a>
                                </div>
                                <div class="ms-4 mt-3 {{ $question->is_favorite ? 'text-warning' : 'text-dark' }}">
                                    @can('markAsFav', $question)
                                        <form action="{{ $question->is_favorite ? route('questions.mark-as-unfav', $question->id) : route('questions.mark-as-fav', $question->id) }}" method="POST">
                                            @csrf
                                            @if ($question->is_favorite)
                                                @method('DELETE')
                                            @endif

                                            <button type="submit" class="favorite btn d-block text-center mb-1 {{ $question->is_favorite ? 'text-warning' : 'text-dark' }}"><i class="fa fa-star fa-2x"></i></button>
                                        </form>
                                    @else
                                        <div><i class="fa fa-star fa-2x"></i> </div>

                                    @endcan
                                    <h4 class="fav-count m-0 text-center">{{$question->favorites_count}}</h4>
                                </div>
                            </div>
                            <div>
                                <div class="text-muted mb-2 text-end">
                                    Asked: {{ $question->created_date }}
                                </div>
                                <div class="d-flex mb-2">
                                    <div>
                                        <img src="{{ $question->owner->avatar }}">
                                    </div>
                                    <div class="mt-2">
                                        {{ $question->owner->name }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @include('answers._create')
        @include('answers._index')
    </div>
@endsection
