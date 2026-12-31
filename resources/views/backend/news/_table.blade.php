<div class="card-header bg-white py-3 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
  <div class="d-flex flex-wrap align-items-center gap-3">
    <span class="fw-bold text-dark">
      <i class="fas fa-layer-group text-primary me-1"></i>
      All Posts (Showing {{ $posts->count() }} of {{ number_format($posts->total()) }})
    </span>

    <!-- Per Page Dropdown (10, 20, 50, 100) -->
    <div class="d-inline-flex align-items-center gap-1 small text-muted">
      <label for="perPageSelect" class="form-label mb-0 text-secondary fw-semibold">Show</label>
      <select id="perPageSelect" class="form-select form-select-sm" style="width: 78px; font-weight: 600;">
        <option value="10" @selected((int)($perPage ?? 10) === 10)>10</option>
        <option value="20" @selected((int)($perPage ?? 10) === 20)>20</option>
        <option value="50" @selected((int)($perPage ?? 10) === 50)>50</option>
        <option value="100" @selected((int)($perPage ?? 10) === 100)>100</option>
      </select>
      <span>entries</span>
    </div>
  </div>

  <span class="badge bg-light text-muted border">Page {{ $posts->currentPage() }} of {{ max(1, $posts->lastPage()) }}</span>
</div>

<div class="table-responsive">
  <table class="table table-hover align-middle mb-0">
    <thead class="table-light text-muted small fw-bold text-uppercase">
      <tr>
        <th style="width: 65px;" class="text-center">Image</th>
        <th>Post Title &amp; Section</th>
        <th style="width: 190px;">Categories</th>
        <th style="width: 160px;">Tags</th>
        <th style="width: 130px;">Date</th>
        <th style="width: 100px;" class="text-center">Status</th>
        <th style="width: 145px;" class="text-end pe-3">Actions</th>
      </tr>
    </thead>
    <tbody>
      @forelse($posts as $post)
        @php
          $thumb = $post->preloaded_thumb ?? ($post->thumbnail_url ?: asset('news-images/news-1.svg'));
          $postCats = $post->preloaded_categories ?? $post->categories_list;
          $postTags = $post->preloaded_tags ?? $post->tags_list;
          $secKey = $post->post_section;
          $secInfo = $sectionOptions[$secKey] ?? $sectionOptions['news'];
          $docUrl = $post->document_url;
          $extUrl = $post->external_url;
          $postSlug = $post->post_name ?: $post->ID;
          $liveUrl = ($post->post_type === 'resource' || $secKey === 'resource')
              ? url('/resources/' . $postSlug)
              : url('/news/' . $postSlug);
        @endphp
        <tr>
          <!-- Thumbnail Image -->
          <td class="text-center">
            <div style="width: 48px; height: 48px; border-radius: 8px; overflow: hidden; background: #f1f5f9; display: inline-flex; align-items: center; justify-content: center; border: 1px solid #e2e8f0;">
              <img src="{{ $thumb }}"
                   alt="{{ $post->clean_title }}"
                   style="width: 100%; height: 100%; object-fit: cover;"
                   onerror="this.onerror=null; this.src='{{ asset('news-images/news-1.svg') }}';">
            </div>
          </td>

          <!-- Post Title, ID, Section Badge, Attachments -->
          <td>
            <div class="d-flex flex-wrap align-items-center gap-1 mb-1">
              <span class="badge bg-light text-secondary border font-monospace" style="font-size: 10.5px;">#{{ $post->ID }}</span>
              <span class="badge {{ $secInfo['badge_class'] }}" style="font-size: 10.5px;">
                <i class="fas {{ $secInfo['icon'] }} me-1"></i>{{ $secInfo['label'] }}
              </span>
              @if($post->is_members_only)
                <span class="badge bg-warning text-dark border border-warning" style="font-size: 10px;" title="Restricted to Logged-In IASSW Members">
                  <i class="fas fa-lock me-1"></i>Members Only
                </span>
              @else
                <span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size: 10px;" title="Free / Open Access for Everyone">
                  <i class="fas fa-lock-open me-1"></i>Free
                </span>
              @endif
              @if($docUrl)
                <a href="{{ $docUrl }}" target="_blank" class="badge bg-danger-subtle text-danger border border-danger-subtle text-decoration-none" style="font-size: 10px;" title="Attached Document">
                  <i class="fas fa-file-pdf me-1"></i>PDF/Doc
                </a>
              @endif
              @if($extUrl)
                <a href="{{ $extUrl }}" target="_blank" class="badge bg-info-subtle text-info border border-info-subtle text-decoration-none" style="font-size: 10px;" title="External / Video Link">
                  <i class="fas fa-video me-1"></i>Link/Video
                </a>
              @endif
            </div>
            <a href="{{ route('admin.news.edit', $postSlug) }}" class="fw-bold text-dark text-decoration-none d-block" style="font-size: 14px;">
              {{ $post->clean_title ?: '(No Title)' }}
            </a>
            <div class="text-muted small text-truncate" style="max-width: 460px;">
              {{ $post->clean_excerpt }}
            </div>
          </td>

          <!-- Categories -->
          <td>
            <div class="d-flex flex-wrap gap-1">
              @if(!empty($postCats))
                @foreach(array_slice($postCats, 0, 3) as $c)
                  <span class="badge" style="background: rgba(12, 76, 129, 0.1); color: #0c4c81; font-weight: 600; font-size: 11px;">
                    {{ is_object($c) ? ($c->name ?? '') : (is_array($c) ? ($c['name'] ?? '') : $c) }}
                  </span>
                @endforeach
                @if(count($postCats) > 3)
                  <span class="badge bg-light text-muted border" style="font-size: 10px;">+{{ count($postCats) - 3 }}</span>
                @endif
              @else
                <span class="text-muted small">—</span>
              @endif
            </div>
          </td>

          <!-- Tags -->
          <td>
            <div class="d-flex flex-wrap gap-1">
              @if(!empty($postTags))
                @foreach(array_slice($postTags, 0, 3) as $tName)
                  <span class="badge bg-light text-secondary border" style="font-size: 10.5px;">
                    #{{ is_object($tName) ? ($tName->name ?? '') : (is_array($tName) ? ($tName['name'] ?? '') : $tName) }}
                  </span>
                @endforeach
                @if(count($postTags) > 3)
                  <span class="badge bg-light text-muted border" style="font-size: 10px;">+{{ count($postTags) - 3 }}</span>
                @endif
              @else
                <span class="text-muted small">—</span>
              @endif
            </div>
          </td>

          <!-- Date -->
          <td>
            <div class="fw-semibold text-dark small">{{ $post->post_date ? $post->post_date->format('d/m/y') : '—' }}</div>
            <div class="text-muted" style="font-size: 11px;">{{ $post->post_date ? $post->post_date->format('h:i A') : '' }}</div>
          </td>

          <!-- Status (with 1-click toggle) -->
          <td class="text-center">
            @if(auth()->user()?->canEdit('posts'))
              <form action="{{ route('admin.news.toggle-status', $postSlug) }}" method="POST" class="d-inline" data-confirm="Change status of Post #{{ $post->ID }} to {{ $post->post_status === 'publish' ? 'Draft' : 'Published' }}?">
                @csrf
                @if($post->post_status === 'publish')
                  <button type="submit" class="btn btn-xs py-1 px-2 border border-success-subtle bg-success-subtle text-success rounded-pill fw-semibold shadow-none" style="font-size: 11px;" title="Click to switch this post to Draft">
                    ● Published <i class="fas fa-arrows-rotate ms-1 opacity-50" style="font-size: 9px;"></i>
                  </button>
                @else
                  <button type="submit" class="btn btn-xs py-1 px-2 border border-secondary-subtle bg-secondary-subtle text-secondary rounded-pill fw-semibold shadow-none" style="font-size: 11px;" title="Click to Publish this post live">
                    ○ Draft <i class="fas fa-arrows-rotate ms-1 opacity-50" style="font-size: 9px;"></i>
                  </button>
                @endif
              </form>
            @else
              @if($post->post_status === 'publish')
                <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1" style="font-size: 11px;">
                  ● Published
                </span>
              @else
                <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2 py-1" style="font-size: 11px;">
                  ○ Draft
                </span>
              @endif
            @endif
          </td>

          <!-- Actions -->
          <td class="text-end pe-3">
            <div class="btn-group btn-group-sm" role="group">
              <a href="{{ route('admin.news.show', $postSlug) }}" 
                 class="btn btn-outline-secondary" 
                 target="_blank"
                 title="Preview Post in Admin (Opens in new page)">
                <i class="fa fa-eye"></i>
              </a>
              @if(auth()->user()?->canEdit('posts'))
              <a href="{{ route('admin.news.edit', $postSlug) }}" class="btn btn-outline-primary" title="Edit Post">
                <i class="fa fa-pen-to-square"></i>
              </a>
              @endif
              @if(auth()->user()?->canDelete('posts'))
              <form action="{{ route('admin.news.destroy', $postSlug) }}" method="POST" class="d-inline" data-confirm="Delete Post #{{ $post->ID }} from all sections?">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger" title="Delete Post">
                  <i class="fa fa-trash-can"></i>
                </button>
              </form>
              @endif
            </div>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="7" class="text-center py-5">
            <div class="text-muted mb-2 fs-2"><i class="fa fa-folder-open opacity-50"></i></div>
            <h5 class="fw-bold text-dark">No Posts Found</h5>
            <p class="text-muted small mb-3">No posts match your current filter criteria.</p>
            <a href="{{ route('admin.news.create') }}" class="btn btn-primary btn-sm"><i class="fa fa-plus-circle me-1"></i>Add First Post</a>
          </td>
        </tr>
      @endforelse
    </tbody>
  </table>
</div>

<div class="card-footer bg-white py-3 border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
  <div class="text-muted small">
    @if($posts->total() > 0)
      Showing {{ $posts->firstItem() }} to {{ $posts->lastItem() }} of {{ number_format($posts->total()) }} entries
    @else
      Showing 0 to 0 of 0 entries
    @endif
  </div>
  @if($posts->hasPages())
    <div class="posts-ajax-pagination">
      {{ $posts->links('pagination::bootstrap-5') }}
    </div>
  @endif
</div>
