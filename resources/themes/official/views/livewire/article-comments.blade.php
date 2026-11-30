@php
    $viewer = auth()->user();
    $canPost = $viewer && ! $article->userHasReachedArticleCommentLimit($viewer);
    $bubble = "relative min-w-0 flex-1 border border-solid border-[#2685bc] bg-[#0b6395] text-white shadow-[0_2px_0_rgba(0,0,0,0.3)] before:absolute before:top-[18px] before:-left-[9px] before:border-y-[7px] before:border-r-[9px] before:border-l-0 before:border-solid before:border-y-transparent before:border-r-[#2685bc] before:content-[''] after:absolute after:top-[19px] after:-left-[7px] after:border-y-[6px] after:border-r-[8px] after:border-l-0 after:border-solid after:border-y-transparent after:border-r-[#0b6395] after:content-['']";
@endphp

<div>
    @if ($article->can_comment && ($canPost || count($article->comments)))
        <section class="mt-6">
            <h2 class="font-ubuntu-condensed m-0 mb-3 text-2xl leading-[1.2] font-normal text-white uppercase [text-shadow:0_1px_rgba(0,0,0,0.3)]">
                {{ __('Comments') }}
            </h2>

            @if ($canPost)
                <form wire:submit="postComment" class="mb-6 flex items-start gap-4" x-data>
                    <x-official.community.head :user="$viewer" />

                    <div class="min-w-0 flex-1">
                        <div @class([$bubble, 'border-[#ff9598]!' => $errors->has('comment')])>
                            <textarea
                                wire:model="comment"
                                wire:keydown.ctrl.enter.prevent="postComment"
                                required
                                maxlength="255"
                                class="relative z-10 m-0 block max-h-[160px] min-h-[84px] w-full resize-y rounded-none border-0 bg-transparent px-3 py-2 text-base leading-[1.4] font-normal text-white placeholder:text-[#9fc6dc] focus:ring-0 focus:outline-none"
                                aria-label="{{ __('Your comment') }}"
                                placeholder="{{ __('Write a comment...') }}"
                            ></textarea>
                        </div>

                        @error('comment')
                            <p class="m-0 mt-1.5 text-sm leading-[1.4] text-[#ff9598]" role="alert">{{ $message }}</p>
                        @enderror

                        <div class="mt-2 flex flex-wrap items-center justify-between gap-3">
                            <span class="flex gap-4 text-sm leading-[1.4]">
                                <span><span x-text="($wire.comment || '').length">{{ mb_strlen($comment) }}</span>/255</span>
                                <span>{{ __('Ctrl + Enter posts') }}</span>
                            </span>

                            <button
                                type="submit"
                                class="block w-fit rounded-[5px] border-2 border-solid border-[#2a9cde] bg-[#0f7dbc] px-4 py-2 text-sm leading-[1.2] font-normal text-white uppercase shadow-[0_3px_0_1px_rgba(0,0,0,0.3)] transition-none hover:border-[#53bdf9] hover:bg-[#2a9cde] hover:text-white active:translate-y-0.5 active:border-[#1e7b9e] active:bg-[#084d74] active:shadow-[0_1px_0_1px_rgba(0,0,0,0.3)] disabled:opacity-40"
                                wire:target="postComment"
                                wire:loading.attr="disabled"
                            >
                                {{ __('Post comment') }}
                            </button>
                        </div>
                    </div>
                </form>
            @endif

            <ul class="m-0 flex list-none flex-col gap-4 p-0">
                @foreach ($article->comments->sortByDesc('created_at') as $comment)
                    <li wire:key="article-comment-{{ $comment->id }}" class="flex items-start gap-4">
                        <a href="{{ route('home.show', $comment->user) }}" class="shrink-0">
                            <x-official.community.head :user="$comment->user" />
                        </a>

                        <div class="{{ $bubble }} px-3 py-2">
                            <div class="flex items-baseline justify-between gap-3">
                                <p class="m-0 min-w-0 truncate text-sm leading-[1.4]">
                                    <a href="{{ route('home.show', $comment->user) }}" class="font-bold text-white hover:text-white hover:underline">
                                        {{ $comment->user->username }}
                                    </a>
                                    <span class="ml-1.5 text-[#9fc6dc]">{{ $comment->created_at->diffForHumans() }}</span>
                                </p>

                                @can('delete', $comment)
                                    <button
                                        type="button"
                                        wire:click="deleteComment({{ $comment->id }})"
                                        wire:loading.attr="disabled"
                                        class="m-0 shrink-0 cursor-pointer rounded-none border-0 bg-transparent p-0 text-xs leading-[1.4] font-normal text-[#9fc6dc] hover:text-[#ff9598] hover:underline disabled:opacity-40"
                                        aria-label="{{ __('Delete comment') }}"
                                    >
                                        {{ __('Delete') }}
                                    </button>
                                @endcan
                            </div>

                            <p class="m-0 mt-0.5 leading-[1.4] break-words whitespace-pre-wrap">{{ $comment->comment }}</p>
                        </div>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif
</div>
