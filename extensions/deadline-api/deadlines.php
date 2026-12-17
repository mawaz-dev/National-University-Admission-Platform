<?php
declare(strict_types=1);

function parseDay(string $date): DateTimeImmutable {
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/D', $date)) {
        throw new InvalidArgumentException('Date must use YYYY-MM-DD.');
    }
    $day = DateTimeImmutable::createFromFormat('!Y-m-d', $date, new DateTimeZone('UTC'));
    if ($day === false || $day->format('Y-m-d') !== $date) {
        throw new InvalidArgumentException('Invalid calendar date.');
    }
    return $day;
}
function demoDeadlines(): array {
    return [
        ['id'=>'D1','institution'=>'Northbridge Example College','program'=>'Computing','deadline'=>'2027-01-20'],
        ['id'=>'D2','institution'=>'Cedar Example University','program'=>'Data Studies','deadline'=>'2027-01-08'],
        ['id'=>'D3','institution'=>'Riverside Example Institute','program'=>'Engineering','deadline'=>'2026-12-20'],
        ['id'=>'D4','institution'=>'Northbridge Example College','program'=>'Software Systems','deadline'=>'2027-02-15'],
        ['id'=>'D5','institution'=>'Maple Example Institute','program'=>'Computing','deadline'=>'2027-01-01']
    ];
}
function findDeadlines(array $rows, string $asOf, string $query='', string $status='all'): array {
    $base=parseDay($asOf);
    if (strlen($query)>100 || !preg_match('//u',$query)) throw new InvalidArgumentException('Search text must be valid and at most 100 bytes.');
    if (!in_array($status,['all','closed','today','upcoming'],true)) throw new InvalidArgumentException('Invalid status.');
    $query=trim($query);$result=[];
    foreach($rows as $r) {
        $end=parseDay($r['deadline']);
        $days=(int)$base->diff($end)->format('%r%a');
        $state=$days<0?'closed':($days===0?'today':'upcoming');
        if($status!=='all' && $state!==$status) continue;
        if($query!=='' && stripos($r['institution'].' '.$r['program'],$query)===false) continue;
        $r['days_remaining']=$days;$r['status']=$state;$result[]=$r;
    }
    usort($result,static fn($a,$b)=>[$a['deadline'],$a['id']]<=>[$b['deadline'],$b['id']]);
    return ['demo_only'=>true,'as_of'=>$asOf,'count'=>count($result),'deadlines'=>$result];
}
function stringParameter(array $query,string $key,string $default): string {
    $value=$query[$key]??$default;
    if(!is_string($value)) throw new InvalidArgumentException('Invalid query parameter.');
    return $value;
}
