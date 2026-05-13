<script>
    function openVisitModal(type,id){
        const modal=document.getElementById(`visit-modal-${type}-${id}`);
        if(modal){modal.classList.remove('hidden'); modal.classList.add('flex');}
    }
    function closeVisitModal(type,id){
        const modal=document.getElementById(`visit-modal-${type}-${id}`);
        if(modal){modal.classList.add('hidden'); modal.classList.remove('flex');}
    }

    document.addEventListener('DOMContentLoaded',()=>{
        @if($errors->any())
            @php
                $visitId = session('visit_id');
                $modalType = collect($errors->keys())->contains('reschedule_date') || collect($errors->keys())->contains('reschedule_time') ? 'reschedule' : 'cancel';
            @endphp
            @if($visitId)
                openVisitModal('{{ $modalType }}', {{ $visitId }});
            @endif
        @endif
    });
</script>