# Frontend Development Guidelines

## Button Styling Standards

### Waves Effect Implementation
All buttons in the application must include the `waves-effect` class for consistent user interaction feedback.

#### Required Button Classes
```html
<!-- Primary Actions -->
<button class="btn btn-primary waves-effect">Primary Action</button>
<a href="#" class="btn btn-primary waves-effect">Primary Link</a>

<!-- Secondary Actions -->
<button class="btn btn-secondary waves-effect">Secondary Action</button>

<!-- Success Actions -->
<button class="btn btn-success waves-effect">Success Action</button>
<a href="#" class="btn btn-success btn-sm waves-effect">Download Template</a>

<!-- Warning Actions -->
<button class="btn btn-warning waves-effect">Warning Action</button>
<button class="btn btn-sm btn-warning waves-effect">Edit</button>

<!-- Danger Actions -->
<button class="btn btn-danger waves-effect">Danger Action</button>
<button class="btn btn-sm btn-danger waves-effect">Delete</button>

<!-- Info Actions -->
<button class="btn btn-info waves-effect">Info Action</button>
```

### Button Implementation Rules

#### 1. **ALL Buttons Must Have `waves-effect`**
- ✅ **Required**: Every button must include `waves-effect` class
- ❌ **Forbidden**: Buttons without `waves-effect` class
- 🎯 **Purpose**: Provides consistent ripple animation feedback

#### 2. **Button Size Standards**
```html
<!-- Standard Buttons -->
<button class="btn btn-primary waves-effect">Standard Button</button>

<!-- Small Buttons (for actions in tables/cards) -->
<button class="btn btn-sm btn-warning waves-effect">Small Action</button>

<!-- Large Buttons (for prominent actions) -->
<button class="btn btn-success btn-lg waves-effect">Large Action</button>
```

#### 3. **Modal Button Standards**
```html
<!-- Modal Footer Buttons -->
<div class="modal-footer">
    <button type="button" class="btn btn-secondary waves-effect" data-bs-dismiss="modal">Cancel</button>
    <button type="submit" class="btn btn-primary waves-effect">Save</button>
</div>
```

#### 4. **Action Button Standards**
```html
<!-- Table/Card Action Buttons -->
<button class="btn btn-sm btn-warning waves-effect" title="Edit">
    <i class="bx bx-edit"></i>
</button>
<button class="btn btn-sm btn-danger waves-effect" title="Delete">
    <i class="bx bx-trash"></i>
</button>
```

### Implementation Examples

#### Quiz Feature Buttons
```html
<!-- Quiz Management -->
<button class="btn btn-info waves-effect" data-bs-toggle="modal">Import Excel</button>
<button class="btn btn-primary waves-effect" data-bs-toggle="modal">Add Question</button>

<!-- Question Actions -->
<button class="btn btn-sm btn-warning waves-effect edit-question">Edit</button>
<button class="btn btn-sm btn-danger waves-effect" data-toggle="delete">Delete</button>

<!-- Template Download -->
<a href="#" class="btn btn-success btn-sm waves-effect">Download Template</a>
```

#### Form Buttons
```html
<!-- Form Submit Buttons -->
<button type="submit" class="btn btn-primary waves-effect">Save</button>
<button type="button" class="btn btn-secondary waves-effect" data-bs-dismiss="modal">Cancel</button>
```

### Quality Assurance

#### Code Review Checklist
- [ ] All buttons have `waves-effect` class
- [ ] Button sizes are appropriate for context
- [ ] Modal buttons follow standard pattern
- [ ] Action buttons use `btn-sm` for compact spaces
- [ ] Icons are properly included with buttons
- [ ] Accessibility attributes (title, aria-label) are present

#### Testing Requirements
- [ ] Ripple animation works on all buttons
- [ ] Buttons are responsive on all screen sizes
- [ ] Hover effects work correctly
- [ ] Focus states are visible for keyboard navigation
- [ ] Button text is readable and properly sized

### Benefits of Waves Effect

#### User Experience
- ✅ **Visual Feedback**: Users get immediate visual confirmation of clicks
- ✅ **Modern Feel**: Material Design inspired interactions
- ✅ **Consistency**: All buttons behave the same way
- ✅ **Accessibility**: Clear interaction feedback

#### Technical Benefits
- ✅ **Standardized**: Consistent implementation across the app
- ✅ **Maintainable**: Easy to identify missing effects
- ✅ **Scalable**: Works with all button types and sizes
- ✅ **Performance**: Lightweight CSS animation

### Common Mistakes to Avoid

#### ❌ **Don't Do This**
```html
<!-- Missing waves-effect -->
<button class="btn btn-primary">Save</button>
<button class="btn btn-danger">Delete</button>

<!-- Inconsistent sizing -->
<button class="btn btn-warning">Edit</button> <!-- Should be btn-sm for table actions -->
```

#### ✅ **Do This Instead**
```html
<!-- With waves-effect -->
<button class="btn btn-primary waves-effect">Save</button>
<button class="btn btn-danger waves-effect">Delete</button>

<!-- Proper sizing -->
<button class="btn btn-sm btn-warning waves-effect">Edit</button>
```

### Implementation Notes

#### CSS Framework Integration
- Uses Bootstrap 5.1.3 button classes
- Waves effect works with all Bootstrap button variants
- Compatible with custom button styles
- Works with both `<button>` and `<a>` elements

#### Browser Compatibility
- Modern browsers (Chrome, Firefox, Safari, Edge)
- Mobile browsers (iOS Safari, Chrome Mobile)
- Graceful degradation for older browsers

#### Performance Considerations
- CSS-only animation (no JavaScript required)
- Minimal performance impact
- Works with existing button event handlers
- No conflicts with other animations

## Best Practices Summary

1. **Always include `waves-effect`** on every button
2. **Use appropriate button sizes** for context
3. **Follow modal button patterns** consistently
4. **Include proper accessibility attributes**
5. **Test ripple animations** during development
6. **Maintain consistency** across all features

This ensures a professional, modern, and consistent user experience throughout the application.
