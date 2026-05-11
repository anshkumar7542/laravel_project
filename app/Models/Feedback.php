<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    use HasFactory;

    // Unit I + VI: Eloquent model maps the feedbacks database table to PHP objects.
    protected $table = 'feedbacks';

    protected $fillable = ['user_id', 'product', 'rating', 'comment', 'sentiment'];

    public function user()
    {
        // Unit I: Model relationship keeps database logic out of Blade views.
        return $this->belongsTo(User::class);
    }

    public static function detectSentiment(int $rating, string $comment): string
    {
        // Unit VI: Simple technology-driven classification before storing data.
        $comment = strtolower($comment);

        $negativeKeywords = ['angry', 'bad', 'broken', 'cancel', 'complaint', 'delay', 'disappointed', 'frustrated', 'issue', 'poor', 'refund', 'slow', 'terrible', 'unhappy', 'worst'];
        $positiveKeywords = ['amazing', 'awesome', 'excellent', 'fast', 'good', 'great', 'happy', 'helpful', 'love', 'perfect', 'satisfied', 'smooth', 'thanks', 'wonderful'];

        $negativeHits = collect($negativeKeywords)->filter(fn (string $keyword) => str_contains($comment, $keyword))->count();
        $positiveHits = collect($positiveKeywords)->filter(fn (string $keyword) => str_contains($comment, $keyword))->count();

        if ($negativeHits > $positiveHits) {
            return 'negative';
        }

        if ($positiveHits > $negativeHits) {
            return 'positive';
        }

        return self::sentimentForRating($rating);
    }

    private static function sentimentForRating(int $rating): string
    {
        return match (true) {
            $rating >= 4 => 'positive',
            $rating === 3 => 'neutral',
            default => 'negative',
        };
    }
}
