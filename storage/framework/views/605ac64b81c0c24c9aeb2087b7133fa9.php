

<?php $__env->startSection('title', 'Agenda Diária - ALERT'); ?>
<?php $__env->startSection('page-title', 'Agenda Diária'); ?>

<?php $__env->startSection('content'); ?>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-calendar-day me-2"></i>
                    Compromissos do Dia
                </h5>
                <div class="d-flex gap-2">
                    <form method="GET" class="d-flex gap-2">
                        <input type="date" name="data" value="<?php echo e($data); ?>" class="form-control" style="width: auto;">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i>
                        </button>
                    </form>
                    <a href="<?php echo e(route('agenda.create')); ?>" class="btn btn-success">
                        <i class="fas fa-plus"></i> Novo Compromisso
                    </a>
                </div>
            </div>
            <div class="card-body">
                <?php if($agendas->count() > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Horário</th>
                                    <th>Nome</th>
                                    <th>Telefone</th>
                                    <th>Descrição</th>
                                    <th>Status</th>
                                    <th>Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $agendas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $agenda): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td>
                                        <strong><?php echo e(\Carbon\Carbon::parse($agenda->horario)->format('H:i')); ?></strong>
                                    </td>
                                    <td><?php echo e($agenda->nome); ?></td>
                                    <td><?php echo e($agenda->telefone ?? '-'); ?></td>
                                    <td>
                                        <span class="text-truncate d-inline-block" style="max-width: 200px;" title="<?php echo e($agenda->descricao); ?>">
                                            <?php echo e($agenda->descricao); ?>

                                        </span>
                                    </td>
                                    <td>
                                        <?php switch($agenda->status):
                                            case ('agendado'): ?>
                                                <span class="badge bg-warning">Agendado</span>
                                                <?php break; ?>
                                            <?php case ('confirmado'): ?>
                                                <span class="badge bg-info">Confirmado</span>
                                                <?php break; ?>
                                            <?php case ('realizado'): ?>
                                                <span class="badge bg-success">Realizado</span>
                                                <?php break; ?>
                                            <?php case ('cancelado'): ?>
                                                <span class="badge bg-danger">Cancelado</span>
                                                <?php break; ?>
                                        <?php endswitch; ?>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="<?php echo e(route('agenda.show', $agenda)); ?>" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="<?php echo e(route('agenda.edit', $agenda)); ?>" class="btn btn-sm btn-outline-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form method="POST" action="<?php echo e(route('agenda.destroy', $agenda)); ?>" class="d-inline">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>
                                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Tem certeza que deseja excluir este compromisso?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="d-flex justify-content-center mt-3">
                        <?php echo e($agendas->links()); ?>

                    </div>
                <?php else: ?>
                    <div class="text-center py-5">
                        <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Nenhum compromisso encontrado para esta data</h5>
                        <p class="text-muted">Clique em "Novo Compromisso" para adicionar um compromisso.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Estatísticas Rápidas -->
<div class="row mt-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-calendar-check fa-2x"></i>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="card-title mb-1">Total Hoje</h6>
                        <h3 class="mb-0"><?php echo e($agendas->total()); ?></h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-clock fa-2x"></i>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="card-title mb-1">Agendados</h6>
                        <h3 class="mb-0"><?php echo e($agendas->where('status', 'agendado')->count()); ?></h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-check-circle fa-2x"></i>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="card-title mb-1">Confirmados</h6>
                        <h3 class="mb-0"><?php echo e($agendas->where('status', 'confirmado')->count()); ?></h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-check-double fa-2x"></i>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="card-title mb-1">Realizados</h6>
                        <h3 class="mb-0"><?php echo e($agendas->where('status', 'realizado')->count()); ?></h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?> 
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\eduar\OneDrive\Área de Trabalho\Projeto-Alert\resources\views/agenda/index.blade.php ENDPATH**/ ?>