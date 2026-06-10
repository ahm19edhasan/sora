@extends('layouts.Front-nav');

@section('title', 'Subscriptions')

<div class="wrapper">
    <div class="title">
        أختر الأشتراك الذي يناسبك !
    </div>

    <form action="{{ route('subscription.update', $user) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="container sub-container">
            <div class="row">
                @foreach($subscriptions as $sub)
                <div class="col-md-4">
                    <input type="hidden" name="subscription" value="{{ $sub->id }}" />
                    <label class="option_item">
                        <input type="checkbox" class="checkbox">
                        <div class="option_inner facebook">
                            <div class="tickmark"></div>
                            <div class="name">{{ $sub->name }}</div>
                            <p class="text">
                                يمكنك أضافة حتى
                                <br>
                                <span class="number"> {{ $sub->number_of_image }} صور</span>
                            </p>
                            <p class="text">
                                وذلك بسعر
                                <br>
                                <span class="price"> {{ $sub->price }} $</span>
                            </p>
                        </div>
                    </label>
                </div>
                @endforeach

            </div>

        </div>
        <div>
            <button type="submit" class="btn btn-success" style="margin-left: 400px; margin-top: 200px;">تأكيد</button>
        </div>
    </form>


</div>

</body>

</html>