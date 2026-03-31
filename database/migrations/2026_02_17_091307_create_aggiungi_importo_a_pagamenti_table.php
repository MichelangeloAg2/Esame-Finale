<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pagamento', function (Blueprint $table) {
            if (!Schema::hasColumn('pagamento', 'importo')) {
                $table->decimal('importo', 10, 2)->default(0)->after('predefinita');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pagamento', function (Blueprint $table) {
            $table->dropColumn('importo');
        });
    }
};
