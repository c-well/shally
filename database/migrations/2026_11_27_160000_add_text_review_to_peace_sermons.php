<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/* The three-step sermon review (2026-11-27): one text to the reviewer, one approval, then publish. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('peace_sermons', function (Blueprint $t) {
            $t->timestamp('review_texted_at')->nullable()->after('review_deadline');
            $t->timestamp('review_reminded_at')->nullable()->after('review_texted_at');
            $t->timestamp('review_escalated_at')->nullable()->after('review_reminded_at');
            $t->string('approved_via', 60)->nullable()->after('review_escalated_at');
            $t->json('original_copy')->nullable()->after('approved_via');
        });
    }

    public function down(): void
    {
        Schema::table('peace_sermons', function (Blueprint $t) {
            $t->dropColumn(['review_texted_at', 'review_reminded_at', 'review_escalated_at', 'approved_via', 'original_copy']);
        });
    }
};
