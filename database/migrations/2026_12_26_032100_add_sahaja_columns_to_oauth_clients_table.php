<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('oauth_clients', function (Blueprint $table) {
            $table->text('secret')->nullable()->change();
            $table->boolean('is_first_party')->default(false)->after('revoked');
            $table->boolean('is_active')->default(true)->after('is_first_party');
            $table->json('redirect_uris')->nullable()->after('is_active');
            $table->json('scopes')->nullable()->after('redirect_uris');
            $table->text('description')->nullable()->after('scopes');
            $table->string('logo_url')->nullable()->after('description');
            $table->timestamp('last_used_at')->nullable()->after('logo_url');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('oauth_clients', function (Blueprint $table) {
            $table->dropColumn([
                'is_first_party',
                'is_active',
                'redirect_uris',
                'scopes',
                'description',
                'logo_url',
                'last_used_at',
            ]);
        });
    }
};

