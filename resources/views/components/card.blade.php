

<div class="card" style="width: 18rem;">
    <img src="{{$argomentImg}}" class="card-img-top img_custom" alt="Immagine di {{$argomentTitle}}">
    <div class="card-body">
        <h5 class="card-title">{{$argomentTitle}}</h5>
        <p class="card-text">{{$argomentContent}}</p>
        <a href="{{route('articles', ['id' => $argomentId])}}" class="btn">Scopri di più</a>
    </div>
</div>