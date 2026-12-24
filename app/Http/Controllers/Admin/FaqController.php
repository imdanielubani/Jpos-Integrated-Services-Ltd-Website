<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Admin\Reorder;
use App\Audit\Audit;
use App\Http\Controllers\Controller;
use App\Models\Faq;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

final class FaqController extends Controller
{
    public function index(): View
    {
        return view('admin.faqs.index', ['faqs' => Faq::orderBy('sort_order')->orderBy('id')->get()]);
    }

    public function create(): View
    {
        return $this->form(new Faq(['is_published' => true]));
    }

    public function store(Request $request): RedirectResponse
    {
        $faq = new Faq(['sort_order' => (int) Faq::max('sort_order') + 1]);
        $this->save($faq, $request);

        return to_route('admin.faqs.index')->with('success', 'Question added.');
    }

    public function edit(Faq $faq): View
    {
        return $this->form($faq);
    }

    public function update(Request $request, Faq $faq): RedirectResponse
    {
        $this->save($faq, $request);

        return to_route('admin.faqs.index')->with('success', 'Question saved.');
    }

    public function destroy(Faq $faq): RedirectResponse
    {
        Audit::record('deleted', 'faqs', $faq, 'Deleted the question "'.Str::limit($faq->question, 60).'"', old: $faq->only(['topic', 'question', 'answer']));
        $faq->delete();

        return to_route('admin.faqs.index')->with('success', 'Question deleted.');
    }

    public function reorder(Request $request): RedirectResponse
    {
        Reorder::apply($request, Faq::class, 'faqs', 'Changed the order of the FAQs');

        return back()->with('success', 'Order saved.');
    }

    private function form(Faq $faq): View
    {
        return view('admin.faqs.form', ['faq' => $faq, 'topics' => Faq::distinct()->orderBy('topic')->pluck('topic')->all()]);
    }

    private function save(Faq $faq, Request $request): void
    {
        $data = $request->validate([
            'topic' => ['required', 'string', 'max:80'],
            'question' => ['required', 'string', 'max:250'],
            'answer' => ['required', 'string', 'max:3000'],
        ]);
        $faq->fill([...$data, 'is_published' => $request->boolean('is_published')]);
        Audit::save('faqs', $faq, ($faq->exists ? 'Updated' : 'Added').' the question "'.Str::limit($faq->question, 60).'"');
    }
}
