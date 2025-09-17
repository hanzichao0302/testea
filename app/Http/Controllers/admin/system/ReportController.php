<?php

namespace App\Http\Controllers\Admin\System;

use App\Http\Controllers\common\AdminController;
use App\Http\Services\annotation\ControllerAnnotation;
use App\Http\Services\annotation\NodeAnnotation;
use App\Models\SystemReport;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

#[ControllerAnnotation(title: '举报记录')]
class ReportController extends AdminController
{
    public function initialize()
    {
        parent::initialize();
        $this->model = new SystemReport();
        $this->order = 'id';
        $this->orderDirection = 'desc';
    }

    /** 列表页：仅查看 */
    #[NodeAnnotation(title: '列表', auth: true)]
    public function index(): View|JsonResponse
    {
        // 举报类型映射
        $typeMap = [
            1 => '无授权',
            2 => '涉嫌欺诈',
            3 => '涉毒违法',
            4 => '其他违规',
        ];

        if (!request()->ajax()) {
            $this->assign(['typeMap' => $typeMap]);
            return $this->fetch(); // 视图：resources/views/admin/system/report/index.blade.php
        }

        // 过滤项：keyword / type / date_range
        [$page, $limit, $where] = $this->buildTableParams(['keyword', 'date_range']);

        $q = $this->model->where($where);

        // 默认仅看未删除
        if (request('is_delete', null) === null) {
            $q->where('is_delete', 0);
        } else {
            $q->where('is_delete', (int)request('is_delete'));
        }

        // 关键词：姓名/联系方式/游戏名/平台
        if ($kw = trim((string)request('keyword',''))) {
            $q->where(function($qq) use ($kw) {
                $qq->where('nickname',  'like', "%{$kw}%")
                    ->orWhere('contact',  'like', "%{$kw}%")
                    ->orWhere('game_name','like', "%{$kw}%")
                    ->orWhere('platform', 'like', "%{$kw}%");
            });
        }

        // 举报类型
        if ($rt = (int)request('report_type', 0)) {
            $q->where('report_type', $rt);
        }

        // 创建时间范围
        if ($range = trim((string)request('date_range',''))) {
            if (str_contains($range, ' - ')) {
                [$b, $e] = explode(' - ', $range, 2);
                $q->where('create_time', '>=', $b)->where('create_time', '<=', $e);
            }
        }

        $count = $q->count();

        $items = $q->orderBy($this->order, $this->orderDirection)
            ->paginate($limit, ['*'], 'page', $page)
            ->items();

        // 补充展示字段
        $data = [];
        foreach ($items as $it) {
            $row = is_array($it) ? $it : $it->toArray();
            $row['report_type_text'] = $typeMap[$row['report_type']] ?? (string)$row['report_type'];
            $row['upload_count'] = $this->countEvidence($row['upload_evidence'] ?? '');
            // 描述列表里只显示前 30 字
            $row['description_short'] = mb_strimwidth((string)$row['description'], 0, 60, '…', 'UTF-8');
            $data[] = $row;
        }

        return json(['code'=>0,'msg'=>'','count'=>$count,'data'=>$data]);
    }

    /** 详情页：仅查看 */
    #[NodeAnnotation(title: '详情', auth: true)]
    public function detail(): View|JsonResponse
    {
        $id = (int)request('id');
        $row = $this->model->find($id);
        if (!$row) return $this->error('数据不存在');

        $typeMap = [
            1 => '无授权',
            2 => '涉嫌欺诈',
            3 => '涉毒违法',
            4 => '其他违规',
        ];

        $evidences = $this->parseEvidence($row->upload_evidence ?? '');

        $this->assign([
            'row' => $row,
            'typeText' => $typeMap[$row->report_type] ?? (string)$row->report_type,
            'evidences' => $evidences,
        ]);
        return $this->fetch(); // 视图：resources/views/admin/system/report/detail.blade.php
    }

    #[NodeAnnotation(title: '处理状态修改', auth: true)]
    public function modify(): \Illuminate\Http\JsonResponse
    {
        $field = request('field');
        if ($field !== 'is_processed') {
            return $this->error('仅允许修改处理状态');
        }
        // 复用 Curd::modify() 的通用逻辑：接收 id / field / value
        return parent::modify();
    }

    /** 解析证据图片：支持逗号分隔 或 JSON 数组 */
    private function parseEvidence(string $raw): array
    {
        $raw = trim($raw);
        if ($raw === '') return [];
        // 先尝试 JSON
        if ($raw[0] === '[' || $raw[0] === '{') {
            try {
                $arr = json_decode($raw, true);
                if (is_array($arr)) {
                    $flat = [];
                    foreach ($arr as $v) {
                        if (is_string($v) && $v !== '') $flat[] = $v;
                        if (is_array($v) && !empty($v['url'])) $flat[] = $v['url'];
                    }
                    return $flat;
                }
            } catch (\Throwable $e) {}
        }
        // 否则逗号分隔
        $parts = array_filter(array_map('trim', explode(',', $raw)));
        return array_values($parts);
    }

    private function countEvidence(string $raw): int
    {
        return count($this->parseEvidence($raw));
    }
}
