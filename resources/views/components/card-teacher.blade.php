
<div class="card" style="width: 18rem;">
    <img src="{{$teacherImg}}" class="card-img-top img_custom" alt="Immagine di {{$teacherName}}">
    <div class="card-body text-center">
        <h5 class="card-title m-2">{{$teacherName}} {{$teacherSurname}}</h5>
        <h6 class="card-subtitle m-2 white-text">{{$teacherRole}}</h6>
        <a href="{{route('aboutUsTeacherDetails', ['id' => $teacherId])}}" class="btn m-2">Leggi di più</a>
    </div>
</div>