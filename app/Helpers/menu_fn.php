<?php

if( !function_exists('generateTree') ){
    function generateTree($data, $baseData){
        // dd($baseData);
        $items = array();
        foreach((array)$data as $v){
            $items[$v['id']]['id'] = $v['id'];
            $items[$v['id']]['pid'] = $v['pid'];
            $items[$v['id']]['sort'] = $v['sort'];
            $items[$v['id']]['content'] = (array_key_exists('content', $baseData[$v['id']]))? $baseData[$v['id']]['content'] : $baseData[$v['id']]['name'];
            $items[$v['id']]['icon'] = $baseData[$v['id']]['icon'];
            $items[$v['id']]['url'] = (array_key_exists('routehome', $baseData[$v['id']]))? $baseData[$v['id']]['routehome'] : "#";
        }
        
        $_data = $items;
        
        $tree = array();
        foreach($items as $k => $item){
            if(isset($items[$item['pid']])){
                
                $items[$item['pid']]['children'][] = &$items[$k];
            }else{
                
                $tree[] = &$items[$k];
            }
        }
        
        
        
        return ['tree' => $tree, 'data' => $_data];
    }
}

if(!function_exists('menuTree')){
    function menuTree($data){

        function t($data, $pid, $blade, $level = 0){
            if($level == '0'){
                $blade[$pid] = '<ul aria-expanded="false" class="collapse first-level">';
            }else{
                $blade[$pid] = '<ul aria-expanded="false" class="collapse level-'.$level.'">';
            }
            $_level = '';
            foreach($data as $v){
                
                
                if(array_key_exists('children', $v)){
                    for($i=0; $i<=$level; $i++){
                        $_level .= '<i class="mdi mdi-playlist-plus"></i>';
                    }
                    $blade[$pid] .= '<li class="sidebar-item"><a class="has-arrow sidebar-link" href="javascript:void(0)" aria-expanded="false">'.$_level.'<span class="hide-menu">'.$v['content'].'</span></a>';
                    $level++;
                    $blade[$pid] .= t($v['children'],$v['id'], $blade, $level);
                    $blade[$pid] .= '</li>';
                }else{
                    for($i=0; $i < ($level-1); $i++){
                        $_level .= '<i class="mdi mdi-playlist-plus"></i>';
                    }
                    $blade[$pid] .= '<li class="sidebar-item"><a class="sidebar-link" href="'.route($v['url']).'">'.$_level.'<i class="mdi mdi-octagram"></i><span class="hide-menu">'.$v['content'].'</span></a></li>';
                }
            }
            
            $blade[$pid] .= '</ul>';
            
            return $blade[$pid];
            
        }

        foreach($data as $v){
            if($v['pid'] == 0){
                if(array_key_exists('children', $v)){
                    $blade[$v['id']] = '<li class="sidebar-item"><a class="sidebar-link has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="'.$v['icon'].'"></i><span class="hide-menu">'.$v['content'].'</span></a>';
                    $blade[$v['id']] .= t($v['children'],$v['id'], $blade);
                    $blade[$v['id']] .= '</li>';
                }else{
                    $blade[$v['id']] = '<li class="sidebar-item"><a class="sidebar-link" href="'.route($v['url']).'"><i class="'.$v['icon'].'"></i><span class="hide-menu">'.$v['content'].'</span></a></li>';
                }
                
            }
        }

        return $blade;
    }
}
