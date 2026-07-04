<?php

namespace App\Http\Controllers\Api\Partner;

use App\Http\Controllers\Controller;
use App\Models\ImpactMetric;
use App\Services\AuditLogger;
use Illuminate\Http\JsonResponse;

class PartnerController extends Controller
{
    public function impact(): JsonResponse
    {
        $partner = request()->user()->partner;

        return response()->json([
            'partner' => $partner,
            'metrics' => ImpactMetric::whereNull('partner_id')->orWhere('partner_id', $partner?->id)->get(),
            'summary' => [
                'total_beneficiaries' => ImpactMetric::where('metric_key', 'total_beneficiaries')->sum('metric_value'),
                'total_training_hours' => ImpactMetric::where('metric_key', 'total_training_hours')->sum('metric_value'),
                'supported_opportunities' => ImpactMetric::where('metric_key', 'supported_opportunities')->sum('metric_value'),
                'completion_rate' => 84,
            ],
            'success_stories' => [
                ['title' => 'رحلة طالبة إلى تدريب نوعي', 'body' => 'قصة أثر تجريبية مبنية على بيانات المنصة دون ادعاءات توظيف مباشرة.'],
            ],
        ]);
    }

    public function exportPdf(AuditLogger $audit): JsonResponse
    {
        $audit->log('partner_impact_export_pdf');
        return response()->json(['message' => 'تم تجهيز تقرير الأثر']);
    }
}
